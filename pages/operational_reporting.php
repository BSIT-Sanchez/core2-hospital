<?php
include '../layout/adminLayout.php';

$operationalReportingContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
  <i class="bx bx-bar-chart-alt-2 text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium truncate">Operational Reporting</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
  <!-- Title + Icon -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-bar-chart-alt-2 text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800 truncate">Operational Reporting</h1>
  </div>

  <!-- Generate Report Button -->
  <button onclick="openReportModal()" 
    class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap mt-2 sm:mt-0">
    <i class="bx bx-plus"></i> Generate Report
  </button>
</div>


  <!-- Reports Table -->
  <div class="bg-white shadow-md rounded-lg p-6 overflow-x-auto">
    <table class="min-w-full table-auto">
      <thead class="bg-gray-100 text-gray-700">
        <tr>
          <th class="px-4 py-2 text-left">Report Name</th>
          <th class="px-4 py-2 text-left">Category</th>
          <th class="px-4 py-2 text-left">Created On</th>
          <th class="px-4 py-2 text-left">Status</th>
          <th class="px-4 py-2 text-left">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-t hover:bg-gray-50">
          <td class="px-4 py-2">Daily Patient Admissions</td>
          <td class="px-4 py-2">Patient Flow</td>
          <td class="px-4 py-2">2025-08-24</td>
          <td class="px-4 py-2">
            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Completed</span>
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

<!-- Modal for Generating Report -->
<div id="reportModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Generate New Report</h2>
    <form>
      <label class="block mb-2">Report Name</label>
      <input type="text" class="w-full border p-2 mb-4 rounded" placeholder="Enter report name" required>

      <label class="block mb-2">Category</label>
      <select class="w-full border p-2 mb-4 rounded" required>
        <option value="">Select Category</option>
        <option value="Patient Flow">Patient Flow</option>
        <option value="Pharmacy">Pharmacy</option>
        <option value="Diagnostics">Diagnostics</option>
      </select>

      <label class="block mb-2">Date Range</label>
      <div class="flex gap-2 mb-4">
        <input type="date" class="w-1/2 border p-2 rounded">
        <input type="date" class="w-1/2 border p-2 rounded">
      </div>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeReportModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Generate</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openReportModal() {
    document.getElementById("reportModal").classList.remove("hidden");
  }
  function closeReportModal() {
    document.getElementById("reportModal").classList.add("hidden");
  }
</script>
';

adminLayout($operationalReportingContent);
?>
