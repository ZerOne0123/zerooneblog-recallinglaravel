@push('style')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
@endpush
<!-- Modal content -->
<div class="max-w-4xl relative rounded-lg bg-white p-4 border sm:p-5 dark:bg-gray-800">
    <!-- Modal header -->
    <div class="mb-4 flex items-center justify-between rounded-t border-b pb-4 sm:mb-5 dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Add Product</h3>

    </div>
    {{-- Alert --}}
    {{-- @if ($errors->any())
    <div class="flex p-4 mb-4 text-sm text-fg-danger-strong rounded-base bg-danger-soft border border-danger-subtle"
        role="alert">
        <svg class="w-4 h-4 me-2 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
            fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <span class="sr-only">Danger</span>
        <div>
            <span class="font-medium">Ensure that these requirements are met:</span>
            <ul class="mt-2 list-disc list-outside space-y-1 ps-2.5">
                @foreach ($errors->all() as $error )
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif --}}

    <!-- Modal body -->
    <form action="/dashboard" method="POST" id="form-post">
        @csrf
        <div class="mb-4">
            <label for="title" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Title</label>
            <input type="text" name="title" id="title"
                class="@error('title') bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500 @enderror focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500 block w-full rounded-lg border border-gray-300  p-2.5 text-sm text-gray-900 "
                placeholder="Type title name" autofocus value="{{ old('title') }}">
            @error('title')
            <p class="mt-2 text-xs text-red-600 dark:text-red-500">{{
                $message }}</p>
            @enderror
        </div>
        <div class="mb-4">
            <label for="category" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Category</label>
            <select id="category" name="id_category"
                class="@error('id_category') bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500 @enderror focus:ring-primary-500 focus:border-primary-500 dark:focus:ring-primary-500 dark:focus:border-primary-500 block w-full rounded-lg border border-gray-300 p-2.5 text-sm text-gray-900 ">
                <option selected="" value="">Select category</option>
                @foreach ( App\Models\Category::get() as $category )
                <option value="{{ $category->id }}" @selected(old ('category')==$category->id)>{{ $category->name }}
                </option>
                @endforeach
            </select>
            @error('id_category')
            <p class="mt-2 text-xs text-red-600 dark:text-red-500">{{
                $message }}</p>
            @enderror
        </div>
        <div class="mb-4"><label for="body"
                class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Body</label>
            <textarea id="body" rows="4" name="body"
                class=" hidden @error('body') bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500 @enderror focus:ring-primary-500 focus:border-primary-500 dark:focus:ring-primary-500 dark:focus:border-primary-500 block w-full rounded-lg border border-gray-300 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400">{{ old('body') }}</textarea>
            <div id="editor"></div>
            
            @error('body')
            <p class="mt-2 text-xs text-red-600 dark:text-red-500">{{
                $message }}</p>
            @enderror
        </div>
        <div class="flex gap-2">
            <button type="submit"
                class="bg-primary-700 hover:bg-primary-800 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 inline-flex items-center rounded-lg px-5 py-2.5 text-center text-sm font-medium text-white focus:outline-none focus:ring-4">
                <svg class="-ml-1 mr-1 h-6 w-6" fill="currentColor" viewbox="0 0 20 20"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                        clip-rule="evenodd" />
                </svg>
                Add new product
            </button>
            <a href="/dashboard"
                class="inline-flex items-center rounded-lg bg-red-600 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300 dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900">
                Cancel
            </a>
        </div>
    </form>
</div>
@push('script')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Write body post here'
    });

    const postForm = document.querySelector('#form-post');
    const postBody = document.querySelector('#body');
    const quillEditor = document.querySelector('#editor');
    
    postForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const content = quillEditor.children[0].innerHTML;
        postBody.value = content;

        postForm.submit();
    });
</script>
@endpush