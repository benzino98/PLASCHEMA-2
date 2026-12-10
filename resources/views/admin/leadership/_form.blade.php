@if($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <p class="font-semibold">Please correct the form errors.</p>
        <ul class="mt-2 list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
    <div class="space-y-6">
        <section class="card">
            <h2 class="text-lg font-semibold text-slate-900">Director Details</h2>
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-slate-700">Full Name</label>
                    <input id="name" name="name" value="{{ old('name', $leader->name) }}" required placeholder="e.g. Dr. Jane Doe" class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label for="position" class="block text-sm font-semibold text-slate-700">Position / Title</label>
                    <input id="position" name="position" value="{{ old('position', $leader->position) }}" required placeholder="e.g. Director of Operations" class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label for="department" class="block text-sm font-semibold text-slate-700">Department (optional)</label>
                    <input id="department" name="department" value="{{ old('department', $leader->department) }}" placeholder="e.g. Operations &amp; Provider Relations" class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="md:col-span-2">
                    <label for="bio" class="block text-sm font-semibold text-slate-700">Biography</label>
                    <textarea id="bio" name="bio" rows="6" required placeholder="Brief professional biography…" class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">{{ old('bio', $leader->bio) }}</textarea>
                </div>
            </div>
        </section>

        <section class="card">
            <h2 class="text-lg font-semibold text-slate-900">Personal Social Media Links</h2>
            <p class="mt-1 text-sm text-slate-500">Optional. Only filled links will appear on the About page.</p>
            @php $social = old('social_links', $leader->social_links ?? []); @endphp
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <div>
                    <label for="social_linkedin" class="block text-sm font-semibold text-slate-700">LinkedIn URL</label>
                    <input id="social_linkedin" name="social_links[linkedin]" type="url" value="{{ $social['linkedin'] ?? '' }}" placeholder="https://linkedin.com/in/..." class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label for="social_twitter" class="block text-sm font-semibold text-slate-700">X / Twitter URL</label>
                    <input id="social_twitter" name="social_links[twitter]" type="url" value="{{ $social['twitter'] ?? '' }}" placeholder="https://x.com/..." class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label for="social_facebook" class="block text-sm font-semibold text-slate-700">Facebook URL</label>
                    <input id="social_facebook" name="social_links[facebook]" type="url" value="{{ $social['facebook'] ?? '' }}" placeholder="https://facebook.com/..." class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label for="social_instagram" class="block text-sm font-semibold text-slate-700">Instagram URL</label>
                    <input id="social_instagram" name="social_links[instagram]" type="url" value="{{ $social['instagram'] ?? '' }}" placeholder="https://instagram.com/..." class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="md:col-span-2">
                    <label for="social_email" class="block text-sm font-semibold text-slate-700">Official Email (optional)</label>
                    <input id="social_email" name="social_links[email]" type="email" value="{{ $social['email'] ?? '' }}" placeholder="name@plaschema.gov.ng" class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20">
                </div>
            </div>
        </section>
    </div>

    <aside class="card h-fit lg:sticky lg:top-6 space-y-5">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">Photo &amp; Display</h2>
            <p class="mt-1 text-sm text-slate-500">Profile picture, ordering, and visibility.</p>
        </div>

        <div>
            <label for="photo" class="block text-sm font-semibold text-slate-700">Profile Picture</label>
            @if($leader->photoUrl())
                <div class="mt-3 flex items-center gap-4">
                    <img src="{{ $leader->photoUrl() }}" alt="{{ $leader->name }}" class="h-20 w-20 rounded-2xl object-cover ring-2 ring-slate-200">
                    <label class="flex items-center gap-2 text-xs text-red-600">
                        <input type="checkbox" name="remove_photo" value="1" class="h-4 w-4 accent-red-600">
                        Remove current photo
                    </label>
                </div>
            @endif
            <input id="photo" name="photo" type="file" accept="image/png,image/jpeg,image/webp" class="mt-3 w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-primary">
            <p class="mt-1.5 text-xs text-slate-500">JPG, PNG, or WebP. Max 2 MB.</p>
        </div>

        <div>
            <label for="sort_order" class="block text-sm font-semibold text-slate-700">Display Order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $leader->sort_order ?? 0) }}" class="mt-2 w-full rounded-lg border border-slate-300 px-4 py-3 text-sm">
            <p class="mt-1 text-xs text-slate-500">Lower numbers appear first.</p>
        </div>

        <label class="flex items-start gap-3">
            <input name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $leader->is_featured)) class="mt-1 h-4 w-4 accent-primary">
            <span>
                <strong class="block text-sm text-slate-900">Featured (Director General)</strong>
                <span class="text-xs text-slate-500">Highlighted in the top spotlight card.</span>
            </span>
        </label>

        <label class="flex items-start gap-3">
            <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $leader->exists ? $leader->is_active : true)) class="mt-1 h-4 w-4 accent-primary">
            <span>
                <strong class="block text-sm text-slate-900">Active</strong>
                <span class="text-xs text-slate-500">Visible on the public About page.</span>
            </span>
        </label>

        <div class="flex gap-3 border-t border-slate-200 pt-5">
            <a href="{{ route('admin.leadership.index') }}" class="btn-outline flex-1 justify-center">Cancel</a>
            <button type="submit" class="btn-primary flex-1 justify-center">
                <i data-lucide="save" class="h-4 w-4"></i>
                Save
            </button>
        </div>
    </aside>
</div>
