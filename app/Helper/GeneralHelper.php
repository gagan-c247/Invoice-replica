<?php

use Carbon\Carbon;

function tOtpVerified() : bool {
    if(session()->has('2fa_passed')) {
        return session('2fa_passed') === true;
    }
    tOtpVerify();
    return false;
}

function tOtpVerify($status = false) : void {
    session(['2fa_passed' => $status]);
}


function tOtpVerifySessionForget() {
    session()->forget('2fa_passed');
}

if (!function_exists('getNextBillableDate')) {

    function getNextBillableDate($interval, $billableDate, $recurrence = [])
    {
        $today = Carbon::today();
        $baseDate = Carbon::parse($billableDate);

        switch ($interval) {

            case 'weekly':
                return getNextWeeklyDate($today, $recurrence);

            case 'monthly':
                return getNextMonthlyDate($today, $recurrence, $baseDate);

            case 'yearly':
                return getNextYearlyDate($today, $recurrence);

            case 'fifteen_days':
                $next = $baseDate->copy()->startOfDay()->addDays(15);
                // If this is behind schedule (overdue), keep advancing by 15 days
                // until we land in the future.
                while ($next->lte($today)) {
                    $next = $next->copy()->addDays(15);
                }
                return $next;

            default:
                return null;
        }
    }
}


function getNextWeeklyDate($today, $recurrence)
{
    $targetDay = $recurrence['week_day'] ?? null;

    if ($targetDay === null) return null;

    $currentDay = $today->dayOfWeek;

    $diff = $targetDay - $currentDay;

    if ($diff <= 0) {
        $diff += 7;
    }

    return $today->copy()->addDays($diff);
}

function getNextMonthlyDate($today, $recurrence, $baseDate)
{
    $day = $recurrence['day'] ?? $baseDate->day;

    $candidate = $today->copy()->day(min($day, $today->daysInMonth));

    if ($candidate->lte($today)) {
        $candidate = $today->copy()->addMonthNoOverflow()
            ->day(min($day, $today->copy()->addMonthNoOverflow()->daysInMonth));
    }

    return $candidate;
}


function getNextYearlyDate($today, $recurrence)
{
    $month = $recurrence['month'] ?? null;
    $day   = $recurrence['day'] ?? null;

    if (!$month || !$day) return null;

    $year = $today->year;

    $day = min($day, Carbon::create($year, $month)->daysInMonth);

    $candidate = Carbon::create($year, $month, $day);

    if ($candidate->lte($today)) {
        $year++;
        $day = min($day, Carbon::create($year, $month)->daysInMonth);
        $candidate = Carbon::create($year, $month, $day);
    }

    return $candidate;
}


function formatAmount($amount)
{
    $amount = (float) $amount;

    // check if decimal part is zero
    if (floor($amount) == $amount) {
        return number_format($amount, 0); // no decimals
    }

    return number_format($amount, 2); // keep 2 decimals
}


function cleanAmount($amount)
{
    if ($amount === null || $amount === '') {
        return '';
    }

    $number = (float) $amount;

    // if decimal is .00 → return integer
    if ((int)$number == $number) {
        return (string)(int)$number;
    }

    // keep max 2 decimals without unnecessary zeros
    return rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.');
}
