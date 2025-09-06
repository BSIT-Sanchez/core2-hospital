<?php
include '../layout/adminLayout.php';

// Page Content
$registrationContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
<nav class="flex flex-wrap items-center text-gray-500 text-sm mb-4 gap-1">
  <i class="bx bx-home text-slate-600 text-lg"></i>
  <a href="../pages/dashboard.php" class="hover:text-slate-600">Dashboard</a>
  <span>/</span>
  <span class="text-slate-700 font-medium">Patient Registration</span>
</nav>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
  <!-- Title + Icon -->
  <div class="flex items-center gap-2 flex-wrap">
    <i class="bx bx-user-plus text-slate-700 text-3xl"></i>
    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Patient Registration</h1>
  </div>

  <!-- Button -->
  <div class="flex justify-start sm:justify-end">
    <button id="openModalBtn" 
      class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg shadow flex items-center gap-2 whitespace-nowrap">
      <i class="bx bx-plus"></i> Register Patient
    </button>
  </div>
</div>


  <!-- Recent Patients Table -->
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-slate-700">Recently Registered Patients</h2>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm text-left text-gray-600">
        <thead class="bg-slate-100 text-gray-700">
          <tr>
            <th class="px-4 py-2">Patient ID</th>
            <th class="px-4 py-2">Full Name</th>
            <th class="px-4 py-2">Date of Birth</th>
            <th class="px-4 py-2">Gender</th>
            <th class="px-4 py-2">Contact</th>
            <th class="px-4 py-2">Registered On</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t">
            <td class="px-4 py-2">P-1001</td>
            <td class="px-4 py-2">John Doe</td>
            <td class="px-4 py-2">1990-01-15</td>
            <td class="px-4 py-2">Male</td>
            <td class="px-4 py-2">+639123456789</td>
            <td class="px-4 py-2">2025-08-24</td>
          </tr>
          <tr class="border-t">
            <td class="px-4 py-2">P-1002</td>
            <td class="px-4 py-2">Jane Smith</td>
            <td class="px-4 py-2">1985-07-22</td>
            <td class="px-4 py-2">Female</td>
            <td class="px-4 py-2">+639987654321</td>
            <td class="px-4 py-2">2025-08-23</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <div id="registrationModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-700">Register New Patient</h2>
        <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
      </div>
      <form action="#" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-gray-700">Full Name</label>
          <input type="text" name="fullname" class="w-full p-2 border rounded-lg focus:ring focus:ring-slate-300" required>
        </div>
        <div>
          <label class="block text-gray-700">Date of Birth</label>
          <input type="date" name="dob" class="w-full p-2 border rounded-lg focus:ring focus:ring-slate-300" required>
        </div>
        <div>
          <label class="block text-gray-700">Gender</label>
          <select name="gender" class="w-full p-2 border rounded-lg focus:ring focus:ring-slate-300" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>
        </div>
        <div>
          <label class="block text-gray-700">Contact Number</label>
          <input type="text" name="contact" class="w-full p-2 border rounded-lg focus:ring focus:ring-slate-300" required>
        </div>
        <div class="col-span-1 md:col-span-2">
          <label class="block text-gray-700">Address</label>
          <textarea name="address" class="w-full p-2 border rounded-lg focus:ring focus:ring-slate-300" rows="2" required></textarea>
        </div>
        <div class="col-span-1 md:col-span-2 flex justify-end">
          <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg shadow">
            <i class="bx bx-plus mr-1"></i> Register Patient
          </button>
        </div>
      </form>
    </div>
  </div>

</div>

<script>
  const modal = document.getElementById("registrationModal");
  document.getElementById("openModalBtn").addEventListener("click", () => modal.classList.remove("hidden"));
  document.getElementById("closeModalBtn").addEventListener("click", () => modal.classList.add("hidden"));
  window.addEventListener("click", (e) => { if (e.target === modal) modal.classList.add("hidden"); });
</script>
';

adminLayout($registrationContent);
?>
