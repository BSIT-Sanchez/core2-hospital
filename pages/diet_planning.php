<?php
include '../layout/adminLayout.php';

$dietPlanningContent = '
<div class="p-6">
<!-- Breadcrumb + Page Header with Add Button -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3 flex-wrap">
  <!-- Breadcrumb -->
  <nav class="flex flex-wrap items-center text-gray-500 text-sm gap-1">
    <i class="bx bx-bowl-rice text-slate-600 text-lg"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span>/</span>
    <span class="text-slate-700 font-medium">Diet Planning</span>
  </nav>

  <!-- Add Button -->
  <div class="flex justify-start sm:justify-end">
    <button onclick="openDietModal()" 
      class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg shadow flex items-center gap-2 whitespace-nowrap">
      <i class="bx bx-plus"></i> Add Diet Plan
    </button>
  </div>
</div>


  <!-- Diet Plans Table -->
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-slate-700">Patient Diet Plans</h2>
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-100">
          <tr>
            <th class="py-3 px-4 border-b text-left">Patient</th>
            <th class="py-3 px-4 border-b text-left">Plan Name</th>
            <th class="py-3 px-4 border-b text-left">Calories</th>
            <th class="py-3 px-4 border-b text-left">Start Date</th>
            <th class="py-3 px-4 border-b text-left">Status</th>
            <th class="py-3 px-4 border-b text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr class="hover:bg-gray-50">
            <td class="py-3 px-4 border-b">John Doe</td>
            <td class="py-3 px-4 border-b">Low Carb Plan</td>
            <td class="py-3 px-4 border-b">1800</td>
            <td class="py-3 px-4 border-b">2025-08-24</td>
            <td class="py-3 px-4 border-b">
              <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Active</span>
            </td>
            <td class="py-3 px-4 border-b">
              <button class="text-blue-600 hover:underline mr-2"><i class="bx bx-edit"></i> Edit</button>
              <button class="text-red-600 hover:underline"><i class="bx bx-trash"></i> Remove</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div id="dietModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Add Diet Plan</h2>
    <form>
      <label class="block mb-2">Patient Name</label>
      <input type="text" class="w-full p-2 border rounded mb-4" placeholder="Enter patient name">

      <label class="block mb-2">Plan Name</label>
      <input type="text" class="w-full p-2 border rounded mb-4" placeholder="Enter diet plan name">

      <label class="block mb-2">Calories (kcal/day)</label>
      <input type="number" class="w-full p-2 border rounded mb-4" placeholder="Enter calories">

      <label class="block mb-2">Start Date</label>
      <input type="date" class="w-full p-2 border rounded mb-4">

      <label class="block mb-2">Status</label>
      <select class="w-full p-2 border rounded mb-4">
        <option>Active</option>
        <option>Pending</option>
        <option>Completed</option>
      </select>

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeDietModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openDietModal() {
    document.getElementById("dietModal").classList.remove("hidden");
  }
  function closeDietModal() {
    document.getElementById("dietModal").classList.add("hidden");
  }
</script>
';

adminLayout($dietPlanningContent);
?>
