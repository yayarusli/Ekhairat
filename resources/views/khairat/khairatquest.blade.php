@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <h1 class="text-2xl font-bold text-gray-700 mb-6">Khairat Requests</h1>

    <!-- Alerts -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded-lg shadow">
            {{ session('error') }}
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">#</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Applicant</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Request Type</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Date</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Dummy Row 1 -->
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-700">1</td>
                    <td class="px-6 py-4 text-sm text-gray-700">Ahmad bin Ali</td>
                    <td class="px-6 py-4 text-sm text-gray-700">Funeral Assistance</td>
                    <td class="px-6 py-4 text-sm text-gray-700">2025-09-02</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <button class="px-3 py-1 bg-green-100 text-green-700 rounded-lg hover:bg-green-200">Approve</button>
                        <button class="px-3 py-1 bg-red-100 text-red-700 rounded-lg hover:bg-red-200">Reject</button>
                    </td>
                </tr>
                <!-- Dummy Row 2 -->
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-700">2</td>
                    <td class="px-6 py-4 text-sm text-gray-700">Fatimah bt Ismail</td>
                    <td class="px-6 py-4 text-sm text-gray-700">Medical Aid</td>
                    <td class="px-6 py-4 text-sm text-gray-700">2025-09-01</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">Approved</span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <button class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">Mark as Completed</button>
                    </td>
                </tr>
                <!-- Dummy Row 3 -->
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-700">3</td>
                    <td class="px-6 py-4 text-sm text-gray-700">Roslan bin Omar</td>
                    <td class="px-6 py-4 text-sm text-gray-700">Education Support</td>
                    <td class="px-6 py-4 text-sm text-gray-700">2025-08-29</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700">Rejected</span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <button class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">View</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
