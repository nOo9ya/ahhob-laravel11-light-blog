<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Models\Ahhob\Comment;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\BlogSetting;
use App\Http\Controllers\Ahhob\AhhobController;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * 댓글 관리 컨트롤러
 *
 * 관리자 패널에서 댓글의 승인, 거부, 수정, 삭제 등을 관리합니다.
 *
 * @package App\Http\Controllers\Ahhob\Admin
 */
class CommentController extends AhhobController
{
    /**
     * 댓글 목록 페이지
     */
    public function index(Request $request): View
    {
        $query = Comment::with(['post', 'parent'])
                       ->orderBy('created_at', 'desc');

        // 상태별 필터링
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 포스트별 필터링
        if ($request->filled('post_id')) {
            $query->where('post_id', $request->post_id);
        }

        // 검색 기능
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('content', 'like', '%' . $request->search . '%')
                  ->orWhere('author_name', 'like', '%' . $request->search . '%')
                  ->orWhere('author_email', 'like', '%' . $request->search . '%');
            });
        }

        $comments = $query->paginate(20);
        $posts = Post::select('id', 'title')->orderBy('title')->get();

        // 댓글 설정과 통계 정보
        $commentSettings = BlogSetting::getCommentSettings();
        $stats = [
            'total' => Comment::count(),
            'approved' => Comment::approved()->count(),
            'pending' => Comment::pending()->count(),
            'spam' => Comment::spam()->count(),
            'trash' => Comment::where('status', 'trash')->count(),
        ];

        return view('admin.comments.index', compact('comments', 'posts', 'commentSettings', 'stats'));
    }

    /**
     * 댓글 상세 보기
     */
    public function show(Comment $comment): View
    {
        $comment->load(['post', 'parent', 'replies']);
        return view('admin.comments.show', compact('comment'));
    }

    /**
     * 댓글 승인
     */
    public function approve(Comment $comment): JsonResponse
    {
        if ($comment->approve()) {
            return response()->json([
                'success' => true,
                'message' => '댓글이 승인되었습니다.',
                'status' => 'approved'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => '댓글 승인에 실패했습니다.'
        ], 500);
    }

    /**
     * 댓글을 승인 대기로 변경
     */
    public function pending(Comment $comment): JsonResponse
    {
        if ($comment->update(['status' => 'pending'])) {
            return response()->json([
                'success' => true,
                'message' => '댓글이 승인 대기 상태로 변경되었습니다.',
                'status' => 'pending'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => '상태 변경에 실패했습니다.'
        ], 500);
    }

    /**
     * 댓글을 스팸으로 표시
     */
    public function spam(Comment $comment): JsonResponse
    {
        if ($comment->markAsSpam()) {
            return response()->json([
                'success' => true,
                'message' => '댓글이 스팸으로 표시되었습니다.',
                'status' => 'spam'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => '스팸 표시에 실패했습니다.'
        ], 500);
    }

    /**
     * 댓글을 휴지통으로 이동
     */
    public function trash(Comment $comment): JsonResponse
    {
        if ($comment->moveToTrash()) {
            return response()->json([
                'success' => true,
                'message' => '댓글이 휴지통으로 이동되었습니다.',
                'status' => 'trash'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => '휴지통 이동에 실패했습니다.'
        ], 500);
    }

    /**
     * 댓글 내용 수정
     */
    public function update(Request $request, Comment $comment): JsonResponse
    {
        $commentSettings = BlogSetting::getCommentSettings();

        $request->validate([
            'content' => 'required|string|max:' . $commentSettings['max_comment_length'],
            'author_name' => 'required|string|max:255',
            'author_email' => 'required|email|max:255',
            'author_website' => 'nullable|url|max:255',
        ]);

        if ($comment->update([
            'content' => $request->content,
            'author_name' => $request->author_name,
            'author_email' => $request->author_email,
            'author_website' => $request->author_website,
        ])) {
            return response()->json([
                'success' => true,
                'message' => '댓글이 수정되었습니다.',
                'comment' => $comment->fresh()
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => '댓글 수정에 실패했습니다.'
        ], 500);
    }

    /**
     * 댓글 완전 삭제
     */
    public function destroy(Comment $comment): JsonResponse
    {
        try {
            $comment->delete();

            return response()->json([
                'success' => true,
                'message' => '댓글이 완전히 삭제되었습니다.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '댓글 삭제에 실패했습니다.'
            ], 500);
        }
    }

    /**
     * 대량 작업 처리
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $request->validate([
            'action' => 'required|in:approve,pending,spam,trash,delete',
            'comment_ids' => 'required|array|min:1',
            'comment_ids.*' => 'integer|exists:comments,id'
        ]);

        $comments = Comment::whereIn('id', $request->comment_ids);
        $count = 0;

        switch ($request->action) {
            case 'approve':
                $count = $comments->update(['status' => 'approved']);
                $message = "{$count}개의 댓글이 승인되었습니다.";
                break;

            case 'pending':
                $count = $comments->update(['status' => 'pending']);
                $message = "{$count}개의 댓글이 승인 대기로 변경되었습니다.";
                break;

            case 'spam':
                $count = $comments->update(['status' => 'spam']);
                $message = "{$count}개의 댓글이 스팸으로 표시되었습니다.";
                break;

            case 'trash':
                $count = $comments->update(['status' => 'trash']);
                $message = "{$count}개의 댓글이 휴지통으로 이동되었습니다.";
                break;

            case 'delete':
                $count = $comments->delete();
                $message = "{$count}개의 댓글이 완전히 삭제되었습니다.";
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'count' => $count
        ]);
    }

    /**
     * 댓글 통계 데이터
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total' => Comment::count(),
            'approved' => Comment::approved()->count(),
            'pending' => Comment::pending()->count(),
            'spam' => Comment::spam()->count(),
            'trash' => Comment::where('status', 'trash')->count(),
            'today' => Comment::whereDate('created_at', today())->count(),
            'this_week' => Comment::whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
        ];

        return response()->json($stats);
    }
}