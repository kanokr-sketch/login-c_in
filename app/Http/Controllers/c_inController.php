<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\c_in;
use Carbon\Carbon;

class c_inController extends Controller
{
    public function showCheckInPage()
    {
        $user = Auth::user();
        $latestCheck = c_in::where('a_e_id', $user->a_e_id ?? $user->id)
            ->latest('id')
            ->first();

        return view('employee.dashboard', compact('latestCheck'));
    }

    // ✅ เช็คอิน
    public function checkIn(Request $request)
    {
        $user = Auth::user();

        c_in::create([
            'a_e_id' => $user->a_e_id ?? $user->id,
            'check_in' => now(),
        ]);

        return redirect()->route('c_in.checkin')->with('success', 'เช็คอินเรียบร้อย!');
    }

    // ✅ เช็คเอาท์
    public function checkOut(Request $request)
    {
        $user = Auth::user();

        $latestCheck = c_in::where('a_e_id', $user->a_e_id ?? $user->id)
            ->whereNull('check_out')
            ->latest('id')
            ->first();

        if (!$latestCheck) {
            return redirect()->route('c_in.checkin')->with('error', 'ไม่มีการเช็คอินล่าสุด');
        }

        $checkIn = Carbon::parse($latestCheck->check_in);
        $checkOut = now();

        $workHours = $checkOut->floatDiffInHours($checkIn);

        $latestCheck->update([
            'check_out' => $checkOut,
            'work_hours' => $workHours,
        ]);

        return redirect()->route('c_in.checkin')
            ->with('success', 'เช็คเอาท์เรียบร้อย! เวลาทำงาน: ' . number_format($workHours, 2) . ' ชั่วโมง');
    }
}
