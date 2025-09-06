<?php
include '../layout/adminLayout.php';

$clinicalPerformanceContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
  <i class="bx bx-line-chart text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium truncate">Clinical Performance Trends</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
  <!-- Title + Icon -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-line-chart text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Clinical Performance Trends</h1>
  </div>

  <!-- Add Trend Button -->
  <button onclick="openTrendModal()" 
    class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
    <i class="bx bx-plus"></i> Add Trend
  </button>
</div>


  <!-- Trends Table -->
  <div class="bg-white shadow-md rounded-lg p-6 overflow-x-auto">
    <table class="min-w-full table-auto">
      <thead class="bg-gray-100 text-gray-700">
        <tr>
          <th class="px-4 py-2 text-left">Trend Name</th>
          <th class="px-4 py-2 text-left">Metric</th>
          <th class="px-4 py-2 text-left">Period</th>
          <th class="px-4 py-2 text-left">Status</th>
          <th class="px-4 py-2 text-left">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-t hover:bg-gray-50">
          <td class="px-4 py-2">Patient Recovery Rate</td>
          <td class="px-4 py-2">Recovery %</td>
          <td class="px-4 py-2">2025 Q3</td>
          <td class="px-4 py-2">
            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Active</span>
          </td>
          <td class="px-4 py-2 flex gap-2">
            <button class="text-blue-500 hover:text-blue-700 font-semibold">
              <i class="bx bx-download"></i> Download
            </button>
            <button class="text-red-500 hover:text-red-700 font-semibold">
              <i class="bx bx-trash"></i> Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal for Adding Trend -->
<div id="trendModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Add Clinical Trend</h2>
    <form>
      <label class="block mb-2">Trend Name</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter trend name" required>

      <label class="block mb-2">Metric</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter metric" required>

      <label class="block mb-2">Period</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter period (e.g., 2025 Q3)" required>

      <label class="block mb-2">Status</label>
      <select class="w-full border p-2 mb-4 rounded">
        <option>Active</option>
        <option>Inactive</option>
      </select>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeTrendModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openTrendModal() {
    document.getElementById("trendModal").classList.remove("hidden");
  }
  function closeTrendModal() {
    document.getElementById("trendModal").classList.add("hidden");
  }
</script>
';

adminLayout($clinicalPerformanceContent);
?>
