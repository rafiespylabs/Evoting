<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Vote') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2>Please Select  Your Right Candidate</h2>
                     @if(session('success'))
                        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('vote.store') }}">
                    @csrf
                    @foreach($candidates as $candidate)
                        <input type="radio" name="candidate_id" value="{{ $candidate->id }}" required>
                        {{ $candidate->name }} ({{ $candidate->party }})
                        <br>
                    @endforeach
                    <button type="submit">Submit Vote</button>
                </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
