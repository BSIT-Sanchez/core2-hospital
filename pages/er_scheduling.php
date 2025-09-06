<?php
include '../layout/adminLayout.php';

// Page Content
$erContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-2 gap-1">
  <i class="bx bx-calendar text-red-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-red-600 font-medium">Emergency Room Scheduling</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
  <!-- Title -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-first-aid text-red-600 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Emergency Room Scheduling</h1>
  </div>

  <!-- Button -->
  <div class="flex justify-start sm:justify-end">
    <button onclick="openERModal()" 
      class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg shadow flex items-center gap-2 whitespace-nowrap">
      <i class="bx bx-plus"></i> Add ER Schedule
    </button>
  </div>
</div>


  <!-- Schedule Table -->
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-slate-700">Current ER Schedules</h2>
    <p class="text-gray-600 mb-4">View and manage emergency room schedules for doctors and staff.</p>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-100">
          <tr>
            <th class="py-3 px-4 border-b text-left">Doctor</th>
            <th class="py-3 px-4 border-b text-left">Shift</th>
            <th class="py-3 px-4 border-b text-left">Date</th>
            <th class="py-3 px-4 border-b text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr class="hover:bg-gray-50">
            <td class="py-3 px-4 border-b">Dr. Mark Santos</td>
            <td class="py-3 px-4 border-b">08:00 AM - 04:00 PM</td>
            <td class="py-3 px-4 border-b">2025-08-25</td>
            <td class="py-3 px-4 border-b">
              <button class="text-blue-600 hover:underline mr-2"><i class="bx bx-edit"></i> Edit</button>
              <button class="text-red-600 hover:underline"><i class="bx bx-trash"></i> Delete</button>
            </td>
          </tr>
          <tr class="hover:bg-gray-50">
            <td class="py-3 px-4 border-b">Dr. Lisa Reyes</td>
            <td class="py-3 px-4 border-b">04:00 PM - 12:00 AM</td>
            <td class="py-3 px-4 border-b">2025-08-25</td>
            <td class="py-3 px-4 border-b">
              <button class="text-blue-600 hover:underline mr-2"><i class="bx bx-edit"></i> Edit</button>
              <button class="text-red-600 hover:underline"><i class="bx bx-trash"></i> Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div id="erModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg">
    <h2 class="text-xl font-semibold mb-4">Add Emergency Room Schedule</h2>
    <form id="erScheduleForm">
      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Doctor Name</label>
        <input type="text" class="w-full border px-3 py-2 rounded" required>
      </div>
      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Shift</label>
        <input type="text" class="w-full border px-3 py-2 rounded" placeholder="e.g. 08:00 AM - 04:00 PM" required>
      </div>
      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Date</label>
        <input type="date" class="w-full border px-3 py-2 rounded" required>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeERModal()" class="px-4 py-2 bg-gray-500 text-white rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
function openERModal() {
  document.getElementById("erModal").classList.remove("hidden");
}
function closeERModal() {
  document.getElementById("erModal").classList.add("hidden");
}
document.getElementById("erScheduleForm").addEventListener("submit", function(e){
  e.preventDefault();
  alert("New Emergency Room Schedule Saved!");
  closeERModal();
});
</script>
';

adminLayout($erContent);
?>
