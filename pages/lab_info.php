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
  <!-- Title -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-test-tube text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Laboratory Information System</h1>
  </div>

  <!-- Button -->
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
          <th class="px-4 py-2 border">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="border px-4 py-2">L001</td>
          <td class="border px-4 py-2">John Doe</td>
          <td class="border px-4 py-2">Blood Test</td>
          <td class="border px-4 py-2">Normal</td>
          <td class="border px-4 py-2">2025-08-24</td>
          <td class="border px-4 py-2"><span class="text-green-600 font-semibold">Completed</span></td>
          <td class="border px-4 py-2">
            <button class="text-blue-600 hover:underline" onclick="editLabRecord()">Edit</button>
            <button class="text-red-600 hover:underline ml-2" onclick="deleteLabRecord()">Delete</button>
          </td>
        </tr>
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
    
    <form id="labForm" class="space-y-4">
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
        <input type="date" name="date" class="w-full border rounded-lg p-2" required>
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

<script>
function openLabModal() {
  document.getElementById("labModal").classList.remove("hidden");
}
function closeLabModal() {
  document.getElementById("labModal").classList.add("hidden");
}
function editLabRecord() {
  openLabModal();
}
function deleteLabRecord() {
  if(confirm("Are you sure you want to delete this record?")) {
    alert("Deleted!");
  }
}
</script>
';

adminLayout($labContent);
?>
