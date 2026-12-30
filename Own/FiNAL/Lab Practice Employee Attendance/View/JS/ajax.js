function escapeHtml(text)
{
    let div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

function clearErrors()
{
    document.getElementById("employeeNameError").innerHTML = "";
    document.getElementById("employeeIdError").innerHTML = "";
    document.getElementById("attendanceDateError").innerHTML = "";
    document.getElementById("attendanceStatusError").innerHTML = "";
}

function showMessage(message, isSuccess)
{
    let messageBox = document.getElementById("formMessage");
    messageBox.className = isSuccess ? "success" : "error";
    messageBox.innerHTML = escapeHtml(message);
}

function renderAttendanceTable(records)
{
    let tableBody = document.getElementById("attendanceTableBody");

    if(!records || records.length === 0)
        {
            tableBody.innerHTML = "<tr><td colspan='6'>No attendance records found.</td></tr>";
            return;
        }

    let html = "";
    for(let i = 0; i < records.length; i++)
        {
            let record = records[i];
            html += "<tr>";
            html += "<td>" + escapeHtml(String(record.id)) + "</td>";
            html += "<td>" + escapeHtml(record.employee_name) + "</td>";
            html += "<td>" + escapeHtml(record.employee_id) + "</td>";
            html += "<td>" + escapeHtml(record.attendance_date) + "</td>";
            html += "<td>" + escapeHtml(record.attendance_status) + "</td>";
            html += "<td><button type='button' class='delete-btn' onclick='deleteAttendanceRecord(" + Number(record.id) + ")'>Delete</button></td>";
            html += "</tr>";
        }

    tableBody.innerHTML = html;
}

function parseJsonResponse(responseText)
{
    try
        {
            return JSON.parse(responseText);
        }
    catch(e)
        {
            return null;
        }
}

function loadAttendance()
{
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
            {
                let data = parseJsonResponse(this.responseText);
                if(data)
                    {
                        renderAttendanceTable(data.records);
                    }
                else
                    {
                        showMessage(this.responseText || "Error loading attendance records", false);
                    }
            }
        else if(this.readyState == 4)
            {
                showMessage("Error loading attendance records", false);
            }
    };
    xhttp.open("GET", "../../Controller/attendanceController.php?action=fetch", true);
    xhttp.send();
}

function submitAttendance(event)
{
    event.preventDefault();
    clearErrors();

    let employeeName = document.getElementById("employee_name").value;
    let employeeId = document.getElementById("employee_id").value;
    let attendanceDate = document.getElementById("attendance_date").value;
    let attendanceStatus = document.getElementById("attendance_status").value;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
            {
                let data = parseJsonResponse(this.responseText);
                if(!data)
                    {
                        showMessage(this.responseText || "Unexpected server response", false);
                        return;
                    }

                if(data.errors)
                    {
                        document.getElementById("employeeNameError").innerHTML = escapeHtml(data.errors.employee_name || "");
                        document.getElementById("employeeIdError").innerHTML = escapeHtml(data.errors.employee_id || "");
                        document.getElementById("attendanceDateError").innerHTML = escapeHtml(data.errors.attendance_date || "");
                        document.getElementById("attendanceStatusError").innerHTML = escapeHtml(data.errors.attendance_status || "");
                    }

                if(data.status === "success")
                    {
                        showMessage(data.message, true);
                        document.getElementById("attendanceForm").reset();
                    }
                else
                    {
                        showMessage(data.message || "Validation failed", false);
                    }

                if(data.records)
                    {
                        renderAttendanceTable(data.records);
                    }
            }
        else if(this.readyState == 4)
            {
                showMessage("Server error while submitting attendance", false);
            }
    };

    let params = "action=add"
        + "&employee_name=" + encodeURIComponent(employeeName)
        + "&employee_id=" + encodeURIComponent(employeeId)
        + "&attendance_date=" + encodeURIComponent(attendanceDate)
        + "&attendance_status=" + encodeURIComponent(attendanceStatus);

    xhttp.open("POST", "../../Controller/attendanceController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send(params);

    return false;
}

function deleteAttendanceRecord(id)
{
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
            {
                let data = parseJsonResponse(this.responseText);
                if(!data)
                    {
                        showMessage(this.responseText || "Unexpected server response", false);
                        return;
                    }
                showMessage(data.message, data.status === "success");
                if(data.records)
                    {
                        renderAttendanceTable(data.records);
                    }
            }
        else if(this.readyState == 4)
            {
                showMessage("Server error while deleting record", false);
            }
    };

    xhttp.open("POST", "../../Controller/attendanceController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("action=delete&id=" + encodeURIComponent(id));
}

window.onload = function(){
    loadAttendance();
};
