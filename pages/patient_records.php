<?php
include '../layout/adminLayout.php';

// Page Content
$recordsContent = '
<div class="p-6">

<!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
  <i class="bx bx-home text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium">Inpatient & Outpatient Records</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
  <!-- Title + Icon -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-notepad text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Patient Records</h1>
  </div>
  <!-- Add Record Button -->
  <button onclick="openModal()" 
    class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
    <i class="bx bx-plus"></i> Add Record
  </button>
</div>



  <!-- Table -->
  <div class="bg-white p-5 rounded-lg shadow overflow-x-auto">
    <table class="w-full min-w-[600px] border-collapse border border-gray-200">
      <thead class="bg-gray-100">
        <tr>
          <th class="border p-3 text-left">Patient Name</th>
          <th class="border p-3 text-left">Type</th>
          <th class="border p-3 text-left">Admission Date</th>
          <th class="border p-3 text-left">Discharge Date</th>
          <th class="border p-3 text-left">Status</th>
          <th class="border p-3 text-left">Actions</th>
        </tr>
      </thead>
      <tbody id="recordsTable">
        <tr>
          <td class="border p-3">John Doe</td>
          <td class="border p-3">Inpatient</td>
          <td class="border p-3">2025-08-10</td>
          <td class="border p-3">2025-08-20</td>
          <td class="border p-3">
            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full">Active</span>
          </td>
          <td class="border p-3 flex gap-2">
            <button class="text-blue-600 hover:underline" onclick="editRecord(\'John Doe\')">Edit</button>
            <button class="text-red-600 hover:underline" onclick="deleteRecord()">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="recordsModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white w-[500px] rounded-lg shadow-lg p-6 relative">
    <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
      <i class="bx bx-x text-2xl"></i>
    </button>
    <h2 class="text-xl font-semibold mb-4">Add Patient Record</h2>
    <form id="recordsForm" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Patient Name</label>
        <input type="text" name="patient_name" class="w-full border rounded-lg p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Type</label>
        <select name="type" class="w-full border rounded-lg p-2" required>
          <option value="Inpatient">Inpatient</option>
          <option value="Outpatient">Outpatient</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Admission Date</label>
        <input type="date" name="admission_date" class="w-full border rounded-lg p-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Discharge Date</label>
        <input type="date" name="discharge_date" class="w-full border rounded-lg p-2">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select name="status" class="w-full border rounded-lg p-2" required>
          <option value="Active">Active</option>
          <option value="Discharged">Discharged</option>
        </select>
      </div>
      <div class="flex justify-end gap-3 mt-4">
        <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openModal() {
    document.getElementById("recordsModal").classList.remove("hidden");
  }
  function closeModal() {
    document.getElementById("recordsModal").classList.add("hidden");
  }
  function editRecord(name) {
    alert("Edit Record: " + name);
    openModal();
  }
  function deleteRecord() {
    if(confirm("Are you sure you want to delete this record?")) {
      alert("Record deleted.");
    }
  }
</script>
';

adminLayout($recordsContent);
?>
