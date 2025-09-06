<?php
include '../layout/adminLayout.php';

$predictiveAnalyticsContent = '
<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-robot text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-slate-700 font-medium">A.I. Predictive Analytics</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-robot text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
      A.I. Predictive Analytics
      <i class="bx bx-brain text-blue-500 text-2xl"></i>
    </h1>
  </div>

  <!-- Analytics Cards -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="bg-white shadow rounded-lg p-6 flex flex-col items-start gap-2">
      <div class="flex items-center gap-2">
        <i class="bx bx-trending-up text-green-500 text-3xl"></i>
        <span class="text-gray-500">Predictions Generated</span>
      </div>
      <h2 class="text-3xl font-bold text-gray-800">128</h2>
      <p class="text-sm text-gray-400">Total AI predictions made</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 flex flex-col items-start gap-2">
      <div class="flex items-center gap-2">
        <i class="bx bx-bar-chart-alt-2 text-blue-500 text-3xl"></i>
        <span class="text-gray-500">High Risk Cases</span>
      </div>
      <h2 class="text-3xl font-bold text-gray-800">32</h2>
      <p class="text-sm text-gray-400">Patients flagged as high risk</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6 flex flex-col items-start gap-2">
      <div class="flex items-center gap-2">
        <i class="bx bx-check-shield text-purple-500 text-3xl"></i>
        <span class="text-gray-500">Predictions Completed</span>
      </div>
      <h2 class="text-3xl font-bold text-gray-800">96</h2>
      <p class="text-sm text-gray-400">Predictions successfully processed</p>
    </div>
  </div>
</div>
';

adminLayout($predictiveAnalyticsContent);
?>
