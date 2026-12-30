<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Employee Attendance Management System</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1>Employee Attendance Management System</h1>

        <form id="attendanceForm" method="post" action="" onsubmit="return submitAttendance(event)">
            <label for="employee_name">Employee Name</label>
            <input type="text" id="employee_name" name="employee_name" placeholder="Enter Employee Name">
            <span id="employeeNameError" class="error"></span>

            <label for="employee_id">Employee ID</label>
            <input type="text" id="employee_id" name="employee_id" placeholder="e.g. EMP-101">
            <span id="employeeIdError" class="error"></span>

            <label for="attendance_date">Attendance Date</label>
            <input type="date" id="attendance_date" name="attendance_date">
            <span id="attendanceDateError" class="error"></span>

            <label for="attendance_status">Attendance Status</label>
            <select id="attendance_status" name="attendance_status">
                <option value="">Select Status</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Leave">Leave</option>
            </select>
            <span id="attendanceStatusError" class="error"></span>

            <input type="submit" id="submit" value="Add Attendance">
        </form>

        <p id="formMessage"></p>

        <h2>Attendance Records</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee Name</th>
                    <th>Employee ID</th>
                    <th>Attendance Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="attendanceTableBody">
                <tr>
                    <td colspan="6">Loading attendance records...</td>
                </tr>
            </tbody>
        </table>

        <script src="../JS/ajax.js"></script>
    </body>
</html>
