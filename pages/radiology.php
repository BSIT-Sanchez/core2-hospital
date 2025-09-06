<?php
include '../layout/adminLayout.php';

$radiologyContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
    <i class="bx bx-radiation text-slate-600 text-lg"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span>/</span>
    <span class="text-slate-700 font-medium truncate">Radiology</span>
  </nav>

  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
    <!-- Title + Icon -->
    <div class="flex items-center gap-2 flex-wrap">
      <i class="bx bx-radiation text-slate-700 text-3xl"></i>
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Radiology</h1>
    </div>
    <!-- Add Button -->
    <button onclick="openRadiologyModal()" 
      class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
      <i class="bx bx-plus"></i> Add Radiology Record
    </button>
  </div>

  <!-- Data Table -->
  <div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="min-w-full border border-gray-200">
      <thead class="bg-gray-100 text-gray-700">
        <tr>
          <th class="py-3 px-4 border-b text-left">ID</th>
          <th class="py-3 px-4 border-b text-left">Patient Name</th>
          <th class="py-3 px-4 border-b text-left">Scan Type</th>
          <th class="py-3 px-4 border-b text-left">Date</th>
          <th class="py-3 px-4 border-b text-left">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr class="hover:bg-gray-50">
          <td class="py-3 px-4 border-b">R-001</td>
          <td class="py-3 px-4 border-b">John Doe</td>
          <td class="py-3 px-4 border-b">X-Ray</td>
          <td class="py-3 px-4 border-b">2025-08-24</td>
          <td class="py-3 px-4 border-b flex flex-wrap gap-2">
            <button class="px-2 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 flex items-center gap-1">Edit</button>
            <button class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 flex items-center gap-1">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Modal -->
  <div id="radiologyModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg p-6 w-full max-w-md md:max-w-lg lg:max-w-xl">
      <h2 class="text-xl font-bold mb-4">Add Radiology Record</h2>
      <form>
        <label class="block mb-2 text-gray-700">Patient Name</label>
        <input type="text" class="w-full px-3 py-2 border rounded mb-4" placeholder="Enter patient name">
        
        <label class="block mb-2 text-gray-700">Scan Type</label>
        <input type="text" class="w-full px-3 py-2 border rounded mb-4" placeholder="Enter scan type">

        <label class="block mb-2 text-gray-700">Upload Scan</label>
        <input type="file" class="w-full px-3 py-2 border rounded mb-4">

        <div class="flex justify-end gap-2 flex-wrap">
          <button type="button" onclick="closeRadiologyModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
        </div>
      </form>
    </div>
  </div>

</div>

<script>
  function openRadiologyModal() {
    document.getElementById("radiologyModal").classList.remove("hidden");
  }
  function closeRadiologyModal() {
    document.getElementById("radiologyModal").classList.add("hidden");
  }
</script>
';

adminLayout($radiologyContent);
?>
