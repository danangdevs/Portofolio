<x-admin-layout title="Edit Profile">
    <div class="max-w-4xl">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Info -->
            <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
                <h3 class="text-lg font-semibold text-white mb-6">Basic Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $profile->name) }}" required
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                        @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-medium text-slate-300 mb-2">Title/Profession</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $profile->title) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="e.g. Full Stack Developer">
                        @error('title')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <label for="bio" class="block text-sm font-medium text-slate-300 mb-2">Bio</label>
                    <textarea id="bio" name="bio" rows="5"
                        class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 resize-none"
                        placeholder="Tell visitors about yourself...">{{ old('bio', $profile->bio) }}</textarea>
                    @error('bio')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6">
                    <label for="photo" class="block text-sm font-medium text-slate-300 mb-2">Profile Photo</label>
                    <div class="flex items-center gap-4">
                        @if($profile->photo)
                        <div class="w-20 h-20 rounded-xl overflow-hidden">
                            <img src="{{ asset('storage/' . $profile->photo) }}" alt="{{ $profile->name }}" class="w-full h-full object-cover">
                        </div>
                        @endif
                        <input type="file" id="photo" name="photo" accept="image/*"
                            class="flex-1 px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-cyan-500 file:text-white file:cursor-pointer">
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Accepted formats: JPG, JPEG, PNG, WebP. Max 2MB.</p>
                    @error('photo')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Contact Info -->
            <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
                <h3 class="text-lg font-semibold text-white mb-6">Contact Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="your@email.com">
                        @error('email')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-300 mb-2">Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="+62 812 3456 7890">
                        @error('phone')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-slate-300 mb-2">Address/Location</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $profile->address) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="Jakarta, Indonesia">
                        @error('address')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
                <h3 class="text-lg font-semibold text-white mb-6">Social Media Links</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="github" class="block text-sm font-medium text-slate-300 mb-2">
                            <i class="fab fa-github mr-2"></i>GitHub
                        </label>
                        <input type="url" id="github" name="github" value="{{ old('github', $profile->github) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="https://github.com/username">
                        @error('github')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="instagram" class="block text-sm font-medium text-slate-300 mb-2">
                            <i class="fab fa-instagram mr-2"></i>Instagram
                        </label>
                        <input type="url" id="instagram" name="instagram" value="{{ old('instagram', $profile->instagram) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="https://instagram.com/username">
                        @error('instagram')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="facebook" class="block text-sm font-medium text-slate-300 mb-2">
                            <i class="fab fa-facebook mr-2"></i>Facebook
                        </label>
                        <input type="url" id="facebook" name="facebook" value="{{ old('facebook', $profile->facebook) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="https://facebook.com/username">
                        @error('facebook')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="px-8 py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-semibold hover:from-violet-600 hover:to-fuchsia-600 transition-all duration-300 shadow-lg shadow-cyan-500/25">
                    <i class="fas fa-save mr-2"></i>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
