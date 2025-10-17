<?php
include '../layout/adminLayout.php';

$labContent = '
<div class="p-6">
<!-- Breadcrumb -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-2 gap-1">
  <i class="bx bx-home text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium">Laboratory Information System</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-test-tube text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Laboratory Information System</h1>
  </div>

  <div class="flex justify-start sm:justify-end">
    <button onclick="openLabModal()" class="px-4 py-2 bg-slate-800 text-white rounded-lg shadow hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap">
      <i class="bx bx-plus"></i> Add Test Record
    </button>
  </div>
</div>

<!-- Data Table -->
<div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
  <table class="min-w-full table-auto border border-gray-200">
    <thead>
      <tr class="bg-gray-100">
        <th class="px-4 py-2 border">Test ID</th>
        <th class="px-4 py-2 border">Patient Name</th>
        <th class="px-4 py-2 border">Test Type</th>
        <th class="px-4 py-2 border">Result</th>
        <th class="px-4 py-2 border">Date</th>
        <th class="px-4 py-2 border">Status</th>
        <th class="px-4 py-2 border">Report</th>
        <th class="px-4 py-2 border">Actions</th>
      </tr>
    </thead>
    <tbody id="labTableBody">
      <tr><td colspan="8" class="text-center py-4 text-gray-500">Loading...</td></tr>
    </tbody>
  </table>
</div>
</div>

<!-- Modal -->
<div id="labModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white w-[500px] rounded-lg shadow-lg p-6 relative">
    <button onclick="closeLabModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
      <i class="bx bx-x text-2xl"></i>
    </button>
    
    <h2 class="text-xl font-semibold mb-4">Add/Edit Test Record</h2>
    
    <form id="labForm" class="space-y-4" enctype="multipart/form-data">
      <input type="hidden" name="id">
      <div>
        <label class="block text-sm font-medium text-gray-700">Patient Name</label>
        <input type="text" name="patient_name" class="w-full border rounded-lg p-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Test Type</label>
        <input type="text" name="test_type" class="w-full border rounded-lg p-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Result</label>
        <input type="text" name="result" class="w-full border rounded-lg p-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Date</label>
        <input type="date" name="test_date" class="w-full border rounded-lg p-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status" class="w-full border rounded-lg p-2">
          <option value="Pending">Pending</option>
          <option value="Processing">Processing</option>
          <option value="Completed">Completed</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Upload Report</label>
        <input type="file" name="report" class="w-full border rounded-lg p-2">
      </div>

      <div class="flex justify-end gap-3 mt-4">
        <button type="button" onclick="closeLabModal()" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>


';

adminLayout($labContent);
?>
<script>
const apiUrl = "https://core2.hospitalmngt2.com/api/lab_records.php";
const baseReportUrl = "https://core2.hospitalmngt2.com/"; // base path for reports

document.addEventListener("DOMContentLoaded", loadLabRecords);

async function loadLabRecords() {
  try {
    const res = await fetch(apiUrl);
    const records = await res.json();
    const tbody = document.getElementById("labTableBody");
    tbody.innerHTML = "";

    if (Array.isArray(records) && records.length > 0) {
      records.forEach(r => {
        // ✅ Use report_path instead of report
        const reportPath = r.report_path
          ? (r.report_path.startsWith("http")
              ? r.report_path // full URL already
              : `${baseReportUrl}${r.report_path}`)
          : null;

        tbody.innerHTML += `
          <tr>
            <td class="border px-4 py-2">L${r.id.toString().padStart(3, "0")}</td>
            <td class="border px-4 py-2">${r.patient_name}</td>
            <td class="border px-4 py-2">${r.test_type}</td>
            <td class="border px-4 py-2">${r.result}</td>
            <td class="border px-4 py-2">${r.test_date}</td>
            <td class="border px-4 py-2">
              <span class="text-${r.status === "Completed" ? "green" : r.status === "Processing" ? "orange" : "gray"}-600 font-semibold">
                ${r.status}
              </span>
            </td>
            <td class="border px-4 py-2 text-center">
              ${reportPath 
                ? `<button onclick="viewReport('${reportPath}')" class="text-blue-600 hover:underline">View</button>` 
                : '<span class="text-gray-400 italic">No file</span>'}
            </td>
            <td class="border px-4 py-2">
              <button onclick="editLabRecord(${r.id})" class="text-blue-600 hover:underline">Edit</button>
              <button onclick="deleteLabRecord(${r.id})" class="text-red-600 hover:underline ml-2">Delete</button>
            </td>
          </tr>`;
      });
    } else {
      tbody.innerHTML = "<tr><td colspan='8' class='text-center py-4 text-gray-500'>No records found.</td></tr>";
    }
  } catch (error) {
    console.error("Error loading records:", error);
  }
}

// View report file
function viewReport(fileUrl) {
  window.open(fileUrl, "_blank");
}

// Modal control
function openLabModal() {
  document.getElementById("labModal").classList.remove("hidden");
  document.getElementById("labForm").reset();
}
function closeLabModal() {
  document.getElementById("labModal").classList.add("hidden");
}

// Submit form
document.getElementById("labForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const formData = new FormData(e.target);
  try {
    const res = await fetch(apiUrl, { method: "POST", body: formData });
    const data = await res.json();
    alert(data.message || data.error);
    closeLabModal();
    loadLabRecords();
  } catch (err) {
    console.error("Error submitting form:", err);
  }
});

// Delete record
async function deleteLabRecord(id) {
  if (!confirm("Are you sure you want to delete this record?")) return;
  try {
    const res = await fetch(apiUrl, { method: "DELETE", body: new URLSearchParams({ id }) });
    const data = await res.json();
    alert(data.message || data.error);
    loadLabRecords();
  } catch (err) {
    console.error("Error deleting record:", err);
  }
}

function editLabRecord(id) {
  alert("Edit functionality coming soon — you can add PUT logic here.");
}
</script>
