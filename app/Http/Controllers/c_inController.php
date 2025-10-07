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
        $latestCheck = c_in::where('a_e_id', $user->a_e_id)
            ->latest('id')
            ->first();

        if ($user->position === 'admin') {
            return view('admin.dashboard', compact('latestCheck'));
        } else {
            return view('employee.dashboard', compact('latestCheck'));
        }
    }

    public function checkIn(Request $request)
    {
        $user = Auth::user();

        $existingCheck = c_in::where('a_e_id', $user->a_e_id)
            ->whereNull('check_out')
            ->first();

        c_in::create([
            'a_e_id' => $user->a_e_id,
            'check_in' => now(),
        ]);

        return redirect()->route('c_in.checkin')->with('success', 'เช็คอินเรียบร้อย!');
    }

    public function checkOut(Request $request)
    {
        $user = Auth::user();

        $latestCheck = c_in::where('a_e_id', $user->a_e_id)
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

        return redirect()->route('c_in.checkin')->with('success', 'เช็คเอาท์เรียบร้อย! ชั่วโมงทำงาน: ' . number_format($workHours, 2) . ' ชั่วโมง');
    }
}
