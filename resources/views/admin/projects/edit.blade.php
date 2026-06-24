<x-layouts.app>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Actualizar Proyecto</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
        <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            @include('admin.projects._form', [
                'services' => $services,
                'project' => $project
            ])
        </form>
    </div>

    @push('scripts')
    <script>

        const quickTitleColors = [
            "#74ec18",
            "#000000",
            "#ffffff",
            "#ef4444",
            "#f59e0b",
            "#3b82f6",
            "#8b5cf6",
            false,
        ];

        const titleToolbar = [
            [{ header: [2, 3, false] }],
            ["bold", "italic", "underline"],
            [{ color: quickTitleColors }],
            [{ list: "ordered" }, { list: "bullet" }],
            ["link", "blockquote"],
            ["clean"],
        ];

        const contentToolbar = [
            ["bold", "italic", "underline"],
            [{ list: "ordered" }, { list: "bullet" }],
            ["link", "blockquote"],
            ["clean"],
        ];

        document.addEventListener("DOMContentLoaded", () => {
            const initializeQuillEditors = () => {
                document.querySelectorAll("[data-quill-editor]").forEach((editorElement) => {

                    const toolbarType = editorElement.dataset.quillToolbar == "content"
                        ? "content":
                        "title";

                    const inputSelector = editorElement.dataset.quillInput;
                    const hiddenInput = inputSelector ? document.querySelector(inputSelector) : null;

                    if (! hiddenInput) return;

                    console.log(hiddenInput);

                    const quill = new Quill(editorElement, {
                        theme: 'snow',
                        modules: {
                            toolbar: toolbarType === "content" ? contentToolbar: titleToolbar,
                        }
                    });

                    if (hiddenInput.value.trim() !== "") {
                        quill.root.innerHTML = hiddenInput.value;
                    }

                    const syncEditorContent = () => {
                        hiddenInput.value = quill.getText().trim().length === 0
                            ? "":
                            quill.root.innerHTML;
                    }

                    syncEditorContent();

                    quill.on("text-change", syncEditorContent);

            })}

            initializeQuillEditors();
        }) 
    </script>
    @endpush

</x-layouts.app>