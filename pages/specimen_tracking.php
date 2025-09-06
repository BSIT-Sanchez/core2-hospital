<?php
include '../layout/adminLayout.php';

$specimenTrackingContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
    <i class="bx bx-test-tube text-slate-600 text-lg"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span>/</span>
    <span class="text-slate-700 font-medium truncate">Specimen Tracking</span>
  </nav>

  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
    <!-- Title + Icon -->
    <div class="flex items-center gap-2 flex-wrap">
      <i class="bx bx-test-tube text-slate-700 text-3xl"></i>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Specimen Tracking</h1>
    </div>
    <!-- Add Button -->
    <button onclick="openSpecimenModal()" 
      class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
      <i class="bx bx-plus"></i> Add Specimen
    </button>
  </div>

  <!-- Specimen Table -->
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-slate-700">Tracked Specimens</h2>
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-100">
          <tr>
            <th class="py-3 px-4 border-b text-left">Specimen ID</th>
            <th class="py-3 px-4 border-b text-left">Patient Name</th>
            <th class="py-3 px-4 border-b text-left">Test Type</th>
            <th class="py-3 px-4 border-b text-left">Collection Date</th>
            <th class="py-3 px-4 border-b text-left">Status</th>
            <th class="py-3 px-4 border-b text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr class="hover:bg-gray-50">
            <td class="py-3 px-4 border-b">SPC-1001</td>
            <td class="py-3 px-4 border-b">Jane Doe</td>
            <td class="py-3 px-4 border-b">Blood Test</td>
            <td class="py-3 px-4 border-b">2025-08-24</td>
            <td class="py-3 px-4 border-b">
              <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">In Lab</span>
            </td>
            <td class="py-3 px-4 border-b flex flex-wrap gap-2">
              <button class="px-2 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 flex items-center gap-1" onclick="editSpecimen(this)">
                <i class="bx bx-edit"></i> Edit
              </button>
              <button class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 flex items-center gap-1" onclick="deleteSpecimen(this)">
                <i class="bx bx-trash"></i> Remove
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div id="specimenModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50 p-4">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md md:max-w-lg lg:max-w-xl">
    <h2 class="text-xl font-bold mb-4">Add/Edit Specimen</h2>
    <form>
      <label class="block mb-2">Specimen ID</label>
      <input type="text" class="w-full p-2 border rounded mb-4" placeholder="Enter specimen ID">

      <label class="block mb-2">Patient Name</label>
      <input type="text" class="w-full p-2 border rounded mb-4" placeholder="Enter patient name">

      <label class="block mb-2">Test Type</label>
      <input type="text" class="w-full p-2 border rounded mb-4" placeholder="Enter test type">

      <label class="block mb-2">Collection Date</label>
      <input type="date" class="w-full p-2 border rounded mb-4">

      <label class="block mb-2">Status</label>
      <select class="w-full p-2 border rounded mb-4">
        <option>Pending</option>
        <option>In Lab</option>
        <option>Completed</option>
      </select>

      <label class="block mb-2">Upload Specimen Image</label>
      <input type="file" accept="image/*" class="w-full p-2 border rounded mb-4">

      <div class="flex justify-end gap-2 flex-wrap">
        <button type="button" onclick="closeSpecimenModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openSpecimenModal() {
    document.getElementById("specimenModal").classList.remove("hidden");
  }
  function closeSpecimenModal() {
    document.getElementById("specimenModal").classList.add("hidden");
  }
  function editSpecimen(button) {
    openSpecimenModal();
  }
  function deleteSpecimen(button) {
    if(confirm("Are you sure you want to delete this specimen?")) {
      button.closest("tr").remove();
    }
  }
</script>
';

adminLayout($specimenTrackingContent);
?>
  