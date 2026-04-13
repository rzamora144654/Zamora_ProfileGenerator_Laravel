<x-layout>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 h-fit">
            <h2 class="text-xl font-medium mb-6">Create New Profile</h2>
            <form action="{{ route('profile.store') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Full Name</label>
                    <input type="text" name="name" required class="w-full border-gray-300 rounded-lg border p-2.5 focus:ring-2 focus:ring-gray-200 outline-none transition">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Age</label>
                        <input type="number" name="age" min="1" required class="w-full border-gray-300 rounded-lg border p-2.5 focus:ring-2 focus:ring-gray-200 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Gender</label>
                        <select name="gender" required class="w-full border-gray-300 rounded-lg border p-2.5 focus:ring-2 focus:ring-gray-200 outline-none transition bg-white">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Academic Program</label>
                    <input type="text" name="program" required class="w-full border-gray-300 rounded-lg border p-2.5 focus:ring-2 focus:ring-gray-200 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Email Address</label>
                    <input type="email" name="email" required class="w-full border-gray-300 rounded-lg border p-2.5 focus:ring-2 focus:ring-gray-200 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Hobbies (Comma-separated, at least 5)</label>
                    <input type="text" name="hobbies" placeholder="e.g., Coding, Reading, Gaming, Music, Sports" required class="w-full border-gray-300 rounded-lg border p-2.5 focus:ring-2 focus:ring-gray-200 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Short Biography</label>
                    <textarea name="biography" rows="4" required class="w-full border-gray-300 rounded-lg border p-2.5 focus:ring-2 focus:ring-gray-200 outline-none transition"></textarea>
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white py-3 rounded-lg hover:bg-gray-800 transition font-medium tracking-wide">Add Profile</button>
            </form>
        </div>

        <div>
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-medium">Saved Profiles</h2>
                @if(count($profiles) > 0)
                    <form action="{{ route('profile.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm bg-red-50 text-red-600 px-4 py-2 rounded-lg border border-red-100 hover:bg-red-100 transition font-medium">Clear All Profiles</button>
                    </form>
                @endif
            </div>

            <div class="space-y-6">
                @forelse($profiles as $profile)
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="border-b pb-4 mb-4">
                            <h3 class="text-xl font-semibold text-gray-900">{{ $profile['name'] }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $profile['age'] }} years old • {{ ucfirst($profile['gender']) }}</p>
                        </div>
                        
                        <div class="space-y-3">
                            <p class="text-sm"><strong class="text-gray-700 font-medium">Program:</strong> {{ $profile['program'] }}</p>
                            <p class="text-sm"><strong class="text-gray-700 font-medium">Email:</strong> {{ $profile['email'] }}</p>
                            
                            <div>
                                <strong class="text-sm text-gray-700 font-medium block mb-2">Hobbies:</strong>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($profile['hobbies'] as $hobby)
                                        <span class="text-xs bg-gray-100 text-gray-700 px-3 py-1 rounded-full">{{ $hobby }}</span>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <strong class="text-sm text-gray-700 font-medium block mb-1">Biography:</strong>
                                <p class="text-sm text-gray-600 leading-relaxed">{{ $profile['biography'] }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-white rounded-xl border border-dashed border-gray-200">
                        <p class="text-gray-400 text-sm">No profiles have been generated yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
        
    </div>
</x-layout>