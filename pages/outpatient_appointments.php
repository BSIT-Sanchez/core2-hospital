<?php
include '../layout/adminLayout.php';

// Page Content
$outpatientContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-2 gap-1">
  <i class="bx bx-home text-slate-600 text-lg"></i>
  <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium">Outpatient Appointments</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
  <!-- Title -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-calendar-week text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Outpatient Appointments</h1>
  </div>

  <!-- Button -->
  <div class="flex justify-start sm:justify-end">
    <button onclick="openModal()" class="px-4 py-2 bg-slate-800 text-white rounded-lg shadow hover:bg-slate-700 flex items-center gap-2 whitespace-nowrap">
      <i class="bx bx-plus"></i> Add New Appointment
    </button>
  </div>
</div>


  <!-- Appointment List Section -->
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-slate-700">Today\'s Appointments</h2>
    <p class="text-gray-600 mb-4">Manage and track outpatient appointments efficiently.</p>

    <!-- Appointment Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-100">
          <tr>
            <th class="py-3 px-4 border-b text-left">Patient Name</th>
            <th class="py-3 px-4 border-b text-left">Doctor</th>
            <th class="py-3 px-4 border-b text-left">Date & Time</th>
            <th class="py-3 px-4 border-b text-left">Status</th>
            <th class="py-3 px-4 border-b text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr class="hover:bg-gray-50">
            <td class="py-3 px-4 border-b">John Doe</td>
            <td class="py-3 px-4 border-b">Dr. Smith</td>
            <td class="py-3 px-4 border-b">2025-08-25 | 10:00 AM</td>
            <td class="py-3 px-4 border-b"><span class="bg-green-100 text-green-600 px-2 py-1 rounded">Confirmed</span></td>
            <td class="py-3 px-4 border-b">
              <button class="text-blue-600 hover:underline mr-2"><i class="bx bx-edit"></i> Edit</button>
              <button class="text-red-600 hover:underline"><i class="bx bx-trash"></i> Cancel</button>
            </td>
          </tr>
          <tr class="hover:bg-gray-50">
            <td class="py-3 px-4 border-b">Jane Smith</td>
            <td class="py-3 px-4 border-b">Dr. Lee</td>
            <td class="py-3 px-4 border-b">2025-08-25 | 2:00 PM</td>
            <td class="py-3 px-4 border-b"><span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded">Pending</span></td>
            <td class="py-3 px-4 border-b">
              <button class="text-blue-600 hover:underline mr-2"><i class="bx bx-edit"></i> Edit</button>
              <button class="text-red-600 hover:underline"><i class="bx bx-trash"></i> Cancel</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div id="appointmentModal" class="fixed inset-0 hidden bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white rounded-lg w-96 p-6 shadow-lg">
    <h3 class="text-lg font-semibold mb-4">Add New Appointment</h3>
    <form>
      <label class="block mb-2 text-gray-700">Patient Name</label>
      <input type="text" class="w-full border rounded px-3 py-2 mb-4" placeholder="Enter patient name">

      <label class="block mb-2 text-gray-700">Doctor</label>
      <input type="text" class="w-full border rounded px-3 py-2 mb-4" placeholder="Enter doctor name">

      <label class="block mb-2 text-gray-700">Date & Time</label>
      <input type="datetime-local" class="w-full border rounded px-3 py-2 mb-4">

      <div class="flex justify-end">
        <button type="button" onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Cancel</button>
        <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal() {
  document.getElementById("appointmentModal").classList.remove("hidden");
}
function closeModal() {
  document.getElementById("appointmentModal").classList.add("hidden");
}
</script>
';

adminLayout($outpatientContent);
?>
