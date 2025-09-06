<?php
include '../layout/adminLayout.php';

// Page Content
$dischargeFollowupContent = '
<div class="p-6">

<!-- Breadcrumb Navigation -->
<nav class="flex items-center text-gray-500 text-sm mb-4 flex-wrap gap-1">
  <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="font-semibold text-gray-700">Discharge & Follow-up</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">
  <div class="flex items-center gap-3">
    <i class="bx bx-log-out-circle text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Patient Discharge Records</h1>
  </div>
  <button onclick="openDischargeModal()" class="w-auto px-4 py-2 bg-slate-800 text-white rounded-lg shadow hover:bg-slate-700 flex items-center gap-2">
    <i class="bx bx-plus"></i> Add Record
  </button>
</div>



  <!-- Table -->
  <div class="bg-white rounded-lg shadow p-4 overflow-x-auto">
    <table class="w-full min-w-[600px] text-left border border-gray-200">
      <thead>
        <tr class="bg-gray-100">
          <th class="p-3 border">Patient Name</th>
          <th class="p-3 border">Discharge Date</th>
          <th class="p-3 border">Follow-up Date</th>
          <th class="p-3 border">Status</th>
          <th class="p-3 border">Actions</th>
        </tr>
      </thead>
      <tbody id="dischargeTable">
        <tr>
          <td class="p-3 border">John Doe</td>
          <td class="p-3 border">2025-08-22</td>
          <td class="p-3 border">2025-09-05</td>
          <td class="p-3 border">
            <span class="px-2 py-1 bg-green-100 text-green-700 rounded">Scheduled</span>
          </td>
          <td class="p-3 border flex gap-2 flex-wrap">
            <button onclick="editDischarge(1)" class="text-blue-600 hover:underline">Edit</button>
            <button onclick="deleteDischarge(1)" class="text-red-600 hover:underline">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="dischargeModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50 p-4">
  <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-6 relative">
    <button onclick="closeDischargeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
      <i class="bx bx-x text-2xl"></i>
    </button>
    <h2 class="text-xl font-semibold mb-4">Add / Edit Discharge Record</h2>
    <form id="dischargeForm" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Patient Name</label>
        <input type="text" id="patientName" name="patientName" class="w-full border rounded-lg p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Discharge Date</label>
        <input type="date" id="dischargeDate" name="dischargeDate" class="w-full border rounded-lg p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Follow-up Date</label>
        <input type="date" id="followUpDate" name="followUpDate" class="w-full border rounded-lg p-2">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select id="status" name="status" class="w-full border rounded-lg p-2">
          <option value="Scheduled">Scheduled</option>
          <option value="Completed">Completed</option>
          <option value="Pending">Pending</option>
        </select>
      </div>
      <div class="flex justify-end gap-3 mt-4 flex-wrap">
        <button type="button" onclick="closeDischargeModal()" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
function openDischargeModal() {
  document.getElementById("dischargeModal").classList.remove("hidden");
}
function closeDischargeModal() {
  document.getElementById("dischargeModal").classList.add("hidden");
}
function editDischarge(id) {
  // Fetch and fill data (AJAX can be added later)
  openDischargeModal();
}
function deleteDischarge(id) {
  if(confirm("Are you sure to delete this record?")) {
    // Delete logic
  }
}
</script>
';

adminLayout($dischargeFollowupContent);
?>
