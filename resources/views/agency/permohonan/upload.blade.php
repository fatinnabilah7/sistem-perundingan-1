@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <h1 class="text-2xl font-bold mb-4">Upload Files</h1>

    <div x-data="fileUploadHandler()" class="p-4 border rounded bg-white shadow">
        <!-- File input -->
        <input type="file" multiple @change="handleFileSelect($event)" class="border p-2">

        <!-- Text showing how many files chosen -->
        <p class="mt-2 text-gray-600" x-text="fileChosenText()"></p>

        <!-- List of files -->
        <ul class="mt-3 list-disc pl-5">
            <template x-for="file in files" :key="file.name">
                <li x-text="file.name"></li>
            </template>
        </ul>
    </div>

</div>

<!-- Alpine.js from CDN -->
<script src="https://unpkg.com/alpinejs" defer></script>

<!-- Alpine component definition -->
<script>
    function fileUploadHandler() {
        return {
            files: [],
            handleFileSelect(event) {
                this.files = Array.from(event.target.files);
            },
            fileChosenText() {
                return this.files.length
                    ? `${this.files.length} file(s) selected`
                    : 'No file chosen';
            }
        }
    }
</script>
@endsection
