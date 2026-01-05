<?php

function validateShiftCheck($checkIn, $checkOut) {
    // Define the shifts
    $shifts = [
        1 => ['start' => '06:00:00', 'end' => '14:00:00'],
        2 => ['start' => '14:00:00', 'end' => '22:00:00'],
        3 => ['start' => '22:00:00', 'end' => '06:00:00'] // Note: spans two days
    ];

    // Convert check-in and check-out to DateTime objects
    $checkInTime = new DateTime($checkIn);
    $checkOutTime = new DateTime($checkOut);

    // Ensure check-in is before check-out
    if ($checkInTime >= $checkOutTime) {
        return "Error: Check-out time must be after check-in time.";
    }

    // Determine which shift the check-in falls into
    $checkInShift = findShift($checkInTime, $shifts);
    $checkOutShift = findShift($checkOutTime, $shifts);

    if (!$checkInShift || !$checkOutShift) {
        return "Error: Check-in or check-out does not fall within a valid shift.";
    }

    // Ensure both check-in and check-out are within the same shift
    if ($checkInShift !== $checkOutShift) {
        return "Error: Check-in and check-out must occur within the same shift.";
    }

    // Check duration (must not exceed 8 hours)
    $interval = $checkInTime->diff($checkOutTime);
    $hours = $interval->h + ($interval->days * 24) + ($interval->i / 60); // Convert to hours

    if ($hours > 8) {
        return "Error: Duration between check-in and check-out exceeds 8 hours.";
    }

    return "Check-in and check-out are valid for Shift $checkInShift.";
}

function findShift($time, $shifts) {
    $formattedTime = $time->format('H:i:s');
    foreach ($shifts as $shift => $period) {
        if ($shift == 3) { // Handle overnight shift
            $start = new DateTime($time->format('Y-m-d') . ' ' . $period['start']);
            $end = (new DateTime($time->format('Y-m-d') . ' ' . $period['end']))->modify('+1 day');
            if ($formattedTime >= $period['start'] || $formattedTime < $period['end']) {
                return $shift;
            }
        } else {
            $start = new DateTime($time->format('Y-m-d') . ' ' . $period['start']);
            $end = new DateTime($time->format('Y-m-d') . ' ' . $period['end']);
            if ($time >= $start && $time < $end) {
                return $shift;
            }
        }
    }
    return false; // Not in any shift
}
