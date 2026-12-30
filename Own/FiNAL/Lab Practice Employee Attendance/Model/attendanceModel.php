<?php

function getAllAttendance($conn): array
{
    $records = [];
    $sql = "SELECT id, employee_name, employee_id, attendance_date, attendance_status FROM attendance ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    if($result)
        {
            while($row = mysqli_fetch_assoc($result))
                {
                    $records[] = $row;
                }
            mysqli_free_result($result);
        }

    return $records;
}

function insertAttendance($conn, string $employeeName, string $employeeId, string $attendanceDate, string $attendanceStatus): bool
{
    $sql = "INSERT INTO attendance (employee_name, employee_id, attendance_date, attendance_status) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if(!$stmt)
        {
            return false;
        }

    mysqli_stmt_bind_param($stmt, "ssss", $employeeName, $employeeId, $attendanceDate, $attendanceStatus);
    $success = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $success;
}

function deleteAttendance($conn, int $id): bool
{
    $sql = "DELETE FROM attendance WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if(!$stmt)
        {
            return false;
        }

    mysqli_stmt_bind_param($stmt, "i", $id);
    $success = mysqli_stmt_execute($stmt);
    $affectedRows = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $success && $affectedRows > 0;
}
