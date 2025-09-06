<?php
include '../layout/adminLayout.php';

$profileContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-user text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-slate-700 font-medium">Profile</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-user-circle text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">User Profile</h1>
  </div>

  <!-- Profile Section -->
  <div class="bg-white shadow rounded-lg p-6">
    <div class="flex flex-col md:flex-row md:gap-6">
      <!-- Avatar & Basic Info -->
      <div class="flex flex-col items-center md:items-start mb-6 md:mb-0">
        <img src="../images/food1.jpg" class="w-28 h-28 rounded-full border-2 border-slate-300 mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Lando Sanchez</h2>
        <p class="text-gray-500">Administrator</p>
        <div class="mt-4 w-full flex justify-center md:justify-start">
          <button class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg shadow flex items-center gap-1">
            <i class="bx bx-edit"></i> Edit Profile
          </button>
        </div>
      </div>

      <!-- Tabs -->
      <div class="flex-1">
        <div class="mb-4 border-b border-gray-200">
          <ul class="flex flex-wrap -mb-px text-sm font-medium text-gray-500">
            <li class="mr-2">
              <button class="inline-block p-4 border-b-2 border-slate-800 rounded-t-lg active" onclick="openTab(event, \'personal\')">Personal Info</button>
            </li>
            <li class="mr-2">
              <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-slate-800" onclick="openTab(event, \'statistics\')">Statistics</button>
            </li>
            <li class="mr-2">
              <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-slate-800" onclick="openTab(event, \'reports\')">User Reports</button>
            </li>
          </ul>
        </div>

        <!-- Tab Contents -->
        <div id="personal" class="tab-content">
          <div class="space-y-3 text-sm">
            <div class="flex justify-between"><span class="text-gray-600 font-medium">Email</span><span class="text-gray-800">lando.sanchez@example.com</span></div>
            <div class="flex justify-between"><span class="text-gray-600 font-medium">Contact</span><span class="text-gray-800">+639123456789</span></div>
            <div class="flex justify-between"><span class="text-gray-600 font-medium">Role</span><span class="text-gray-800">Administrator</span></div>
            <div class="flex justify-between"><span class="text-gray-600 font-medium">Department</span><span class="text-gray-800">IT Department</span></div>
            <div class="flex justify-between"><span class="text-gray-600 font-medium">Joined On</span><span class="text-gray-800">2024-01-15</span></div>
            <div class="flex justify-between"><span class="text-gray-600 font-medium">Last Login</span><span class="text-gray-800">2025-08-24 09:30 AM</span></div>
            <div class="flex justify-between"><span class="text-gray-600 font-medium">Address</span><span class="text-gray-800">Quezon City, Philippines</span></div>
          </div>
        </div>

        <div id="statistics" class="tab-content hidden">
          <p class="text-gray-600 text-sm text-center">User statistics, activity summary, or other relevant info will appear here.</p>
        </div>

        <div id="reports" class="tab-content hidden">
          <p class="text-gray-600 text-sm text-center">User-generated reports, logs, or analytics will be displayed here.</p>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
function openTab(evt, tabName) {
  var i, tabcontent, tabbuttons;
  tabcontent = document.getElementsByClassName("tab-content");
  for (i = 0; i < tabcontent.length; i++) { tabcontent[i].classList.add("hidden"); }
  tabbuttons = evt.currentTarget.parentNode.parentNode.getElementsByTagName("button");
  for (i = 0; i < tabbuttons.length; i++) { tabbuttons[i].classList.remove("border-slate-800", "text-slate-800"); tabbuttons[i].classList.add("border-transparent", "text-gray-500"); }
  document.getElementById(tabName).classList.remove("hidden");
  evt.currentTarget.classList.add("border-slate-800", "text-slate-800");
}
</script>
';

adminLayout($profileContent);
?>
