<?php
include '../layout/adminLayout.php';

$doctorAvailabilityContent = '
<div class="p-6">

<!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-2 gap-1">
  <i class="bx bx-home text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium">Doctor Availability</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
  <!-- Title -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-user-check text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Doctor Availability</h1>
  </div>

  <!-- Button -->
  <div class="flex justify-start sm:justify-end">
    <button onclick="openAvailabilityModal()" 
      class="px-4 py-2 bg-slate-800 text-white rounded-lg shadow hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap">
      <i class="bx bx-plus"></i> Add Availability
    </button>
  </div>
</div>


  <!-- Availability Table -->
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-slate-700">Scheduled Availability</h2>
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-100">
          <tr>
            <th class="py-3 px-4 border-b text-left">Doctor</th>
            <th class="py-3 px-4 border-b text-left">Specialty</th>
            <th class="py-3 px-4 border-b text-left">Date</th>
            <th class="py-3 px-4 border-b text-left">Time Slots</th>
            <th class="py-3 px-4 border-b text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr class="hover:bg-gray-50">
            <td class="py-3 px-4 border-b">Dr. Smith</td>
            <td class="py-3 px-4 border-b">Cardiology</td>
            <td class="py-3 px-4 border-b">2025-08-26</td>
            <td class="py-3 px-4 border-b">09:00 AM - 12:00 PM</td>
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
<div id="availabilityModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Add Doctor Availability</h2>
    <form>
      <label class="block mb-2">Doctor Name</label>
      <input type="text" class="w-full p-2 border rounded mb-4" placeholder="Enter doctor name">

      <label class="block mb-2">Specialty</label>
      <input type="text" class="w-full p-2 border rounded mb-4" placeholder="Enter specialty">

      <label class="block mb-2">Date</label>
      <input type="date" class="w-full p-2 border rounded mb-4">

      <label class="block mb-2">Time Slots</label>
      <input type="text" class="w-full p-2 border rounded mb-4" placeholder="e.g. 09:00 AM - 12:00 PM">

      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeAvailabilityModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded hover:bg-slate-700">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openAvailabilityModal() {
    document.getElementById("availabilityModal").classList.remove("hidden");
  }
  function closeAvailabilityModal() {
    document.getElementById("availabilityModal").classList.add("hidden");
  }
</script>
';

adminLayout($doctorAvailabilityContent);
?>
