@push('style')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
@endpush
<!-- Modal content -->
<div class="max-w-4xl relative rounded-lg bg-white p-4 border sm:p-5 dark:bg-gray-800">
    <!-- Modal header -->
    <div class="mb-4 flex items-center justify-between rounded-t border-b pb-4 sm:mb-5 dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Edit Product</h3>

    </div>

    <form action="/dashboard/{{ $post->slug }}" method="POST" id="form-post">
        @csrf
        @method('PATCH')
        <div class="mb-4">
            <label for="title" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Title</label>
            <input type="text" name="title" id="title"
                class="@error('title') bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500 @enderror focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500 block w-full rounded-lg border border-gray-300  p-2.5 text-sm text-gray-900 "
                placeholder="Type title name" autofocus value="{{ old('title') ?? $post->title }}">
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
                <option value="{{ $category->id }}" @selected((old ('category') ?? $category->id)==$category->id)>{{
                    $category->name }}
                </option>
                @endforeach
            </select>
            @error('id_category')
            <p class="mt-2 text-xs text-red-600 dark:text-red-500">{{
                $message }}</p>
            @enderror
        </div>
        <div class="mb-4"><label for="description"
                class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Body</label>
            <textarea id="body" rows="4" name="body"
                class="hidden @error('body') bg-red-50 border-red-500 text-red-900 placeholder-red-700 focus:ring-red-500 focus:border-red-500 @enderror focus:ring-primary-500 focus:border-primary-500 dark:focus:ring-primary-500 dark:focus:border-primary-500 block w-full rounded-lg border border-gray-300 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                placeholder="Write body post here">{{ old('body') ?? $post->body }}</textarea>
            <div id="editor">{!! old('body',$post->body) !!}</div>
            @error('body')
            <p class="mt-2 text-xs text-red-600 dark:text-red-500">{{
                $message }}</p>
            @enderror
        </div>
        <div class="flex gap-2">
            <button type="submit"
                class="bg-primary-700 hover:bg-primary-800 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800 inline-flex items-center rounded-lg px-5 py-2.5 text-center text-sm font-medium text-white focus:outline-none focus:ring-4">
                <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor"
                    aria-hidden="true">
                    <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" />
                </svg>
                Update product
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