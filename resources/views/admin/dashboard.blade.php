<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2>Admin Dashboard</h2>
                    <ul>
                        <li>Total Voters: {{ $totalVoters }}</li>
                        <li>Total Candidates: {{ $totalCandidates }}</li>
                        <li>Total Votes Cast: {{ $totalVotes }}</li>
                    </ul>
                    <a href="{{ route('admin.results') }}"
                   style="background:#2563eb;color:#fff;padding:10px 18px;
          border-radius:6px;text-decoration:none;font-weight:600;margin-top:10px;display:inline-block;">
                    View Election Results
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
