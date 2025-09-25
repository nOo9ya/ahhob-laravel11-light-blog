<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\TrustedDevice;
use Illuminate\Http\Request;

/**
 * 신뢰할 수 있는 기기 관리 컨트롤러
 * 
 * 2FA 인증에서 신뢰할 수 있는 기기로 등록된 기기들을 관리
 */
class TrustedDeviceController extends AhhobController
{
    /**
     * 신뢰할 수 있는 기기 목록
     */
    public function index()
    {
        $devices = TrustedDevice::where('user_id', auth()->id())
            ->orderBy('last_used_at', 'desc')
            ->get();
            
        return view('admin.trusted-devices.index', compact('devices'));
    }

    /**
     * 특정 기기 삭제
     */
    public function destroy(TrustedDevice \$device)
    {
        // 본인의 기기만 삭제 가능
        if (\$device->user_id !== auth()->id()) {
            abort(403);
        }
        
        \$device->delete();
        
        return redirect()->route('admin.trusted-devices.index')
            ->with('success', '신뢰할 수 있는 기기가 삭제되었습니다.');
    }

    /**
     * 모든 신뢰 기기 삭제
     */
    public function clearAll()
    {
        TrustedDevice::where('user_id', auth()->id())->delete();
        
        return redirect()->route('admin.trusted-devices.index')
            ->with('success', '모든 신뢰할 수 있는 기기가 삭제되었습니다.');
    }
}
