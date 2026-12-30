<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/../Model/attendanceModel.php";

header("Content-Type: application/json");

function validateEmployeeName(string $EmployeeName): string
{
    if($EmployeeName == "")
        {
            return "Employee Name Is Required";
        }
    if(!preg_match("/^[a-zA-Z ]+$/", $EmployeeName))
        {
            return "Employee Name must contain only letters and spaces";
        }
    return "";
}

function validateEmployeeId(string $EmployeeId): string
{
    if($EmployeeId == "")
        {
            return "Employee ID Is Required";
        }
    if(!preg_match("/^EMP-\d{3,}$/", $EmployeeId))
        {
            return "Employee ID must follow format EMP-101 (e.g. EMP-101)";
        }
    return "";
}

function validateAttendanceDate(string $AttendanceDate): string
{
    if($AttendanceDate == "")
        {
            return "Attendance Date Is Required";
        }
    $dateObj = DateTime::createFromFormat("Y-m-d", $AttendanceDate);
    if(!$dateObj || $dateObj->format("Y-m-d") !== $AttendanceDate)
        {
            return "Enter a valid Attendance Date";
        }
    return "";
}

function validateAttendanceStatus(string $AttendanceStatus): string
{
    $allowedStatuses = ["Present", "Absent", "Leave"];
    if($AttendanceStatus == "")
        {
            return "Attendance Status Is Required";
        }
    if(!in_array($AttendanceStatus, $allowedStatuses, true))
        {
            return "Attendance Status must be Present, Absent, or Leave";
        }
    return "";
}

$action = trim($_POST["action"] ?? $_GET["action"] ?? "fetch");

if($action == "fetch")
    {
        $records = getAllAttendance($conn);
        mysqli_close($conn);
        echo json_encode([
            "status" => "success",
            "message" => "",
            "errors" => [],
            "records" => $records
        ]);
        exit();
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && $action == "add")
    {
        $EmployeeName = trim($_POST["employee_name"] ?? "");
        $EmployeeId = trim($_POST["employee_id"] ?? "");
        $AttendanceDate = trim($_POST["attendance_date"] ?? "");
        $AttendanceStatus = trim($_POST["attendance_status"] ?? "");

        $EmployeeNameError = validateEmployeeName($EmployeeName);
        $EmployeeIdError = validateEmployeeId($EmployeeId);
        $AttendanceDateError = validateAttendanceDate($AttendanceDate);
        $AttendanceStatusError = validateAttendanceStatus($AttendanceStatus);

        if($EmployeeNameError == "" && $EmployeeIdError == "" && $AttendanceDateError == "" && $AttendanceStatusError == "")
            {
                if(insertAttendance($conn, $EmployeeName, $EmployeeId, $AttendanceDate, $AttendanceStatus))
                    {
                        $records = getAllAttendance($conn);
                        mysqli_close($conn);
                        echo json_encode([
                            "status" => "success",
                            "message" => "Attendance record added successfully",
                            "errors" => [],
                            "records" => $records
                        ]);
                        exit();
                    }
                else
                    {
                        $records = getAllAttendance($conn);
                        mysqli_close($conn);
                        echo json_encode([
                            "status" => "error",
                            "message" => "Failed to add attendance record",
                            "errors" => [],
                            "records" => $records
                        ]);
                        exit();
                    }
            }
        else
            {
                $records = getAllAttendance($conn);
                mysqli_close($conn);
                echo json_encode([
                    "status" => "error",
                    "message" => "Please fix the validation errors",
                    "errors" => [
                        "employee_name" => $EmployeeNameError,
                        "employee_id" => $EmployeeIdError,
                        "attendance_date" => $AttendanceDateError,
                        "attendance_status" => $AttendanceStatusError
                    ],
                    "records" => $records
                ]);
                exit();
            }
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && $action == "delete")
    {
        $id = intval($_POST["id"] ?? 0);
        if($id <= 0)
            {
                $records = getAllAttendance($conn);
                mysqli_close($conn);
                echo json_encode([
                    "status" => "error",
                    "message" => "Invalid record ID",
                    "errors" => [],
                    "records" => $records
                ]);
                exit();
            }

        if(deleteAttendance($conn, $id))
            {
                $records = getAllAttendance($conn);
                mysqli_close($conn);
                echo json_encode([
                    "status" => "success",
                    "message" => "Attendance record deleted successfully",
                    "errors" => [],
                    "records" => $records
                ]);
                exit();
            }
        else
            {
                $records = getAllAttendance($conn);
                mysqli_close($conn);
                echo json_encode([
                    "status" => "error",
                    "message" => "Attendance record not found or could not be deleted",
                    "errors" => [],
                    "records" => $records
                ]);
                exit();
            }
    }

mysqli_close($conn);
echo json_encode([
    "status" => "error",
    "message" => "Invalid request action",
    "errors" => [],
    "records" => []
]);
exit();
