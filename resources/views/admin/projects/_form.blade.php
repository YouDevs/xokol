@php
    $isEdit = isset($project);
    $selectedServices = old('service_ids', $isEdit ? $project->services->pluck('id')->all(): []);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="title" class="block text-sm font-medium mb-1">Titulo</label>
        <input id="title" name="title" type="text" value="{{ old('title', $project->title ?? '') }}"
            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2" required>
        @error('title')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium mb-1">Contenido</label>
        <textarea id="description" name="description" rows="5"
            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image_carousel" class="block text-sm font-medium mb-1">Imagen Carousel</label>
        <input id="image_carousel" name="image_carousel" type="file" accept="image/*"
            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2">
        @error('image_carousel')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror

        @if($isEdit && $project->image_carousel)
            <div class="mt-2">
                <img
                    src="{{ Storage::url($project->image_carousel) }}"
                    alt="{{ $project->title }}"
                    class="h-64 w-auto rounded-md border border-gray-200 dark:border-gray-700 p-4"
                >
            </div>
        @endif

    </div>

    <div>
        <label for="grid_image" class="block text-sm font-medium mb-1">Imagen Grid</label>
        <input id="grid_image" name="grid_image" type="file" accept="image/*"
            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2">
        @error('grid_image')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror

        @if($isEdit && $project->grid_image)
            <div class="mt-2">
                <img
                    src="{{ Storage::url($project->grid_image) }}"
                    alt="{{ $project->title }}"
                    class="h-64 w-auto rounded-md border border-gray-200 dark:border-gray-700 p-4"
                >
            </div>
        @endif

    </div>

    <div>
        <label for="grid_image_size" class="block text-sm font-medium mb-1">Tamano Grid</label>
        <select id="grid_image_size" name="grid_image_size"
            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2" required>
            <option value="1" @selected((string) old('grid_image_size', $project->grid_image_size ?? '1') === '1')>1</option>
            <option value="2" @selected((string) old('grid_image_size', $project->grid_image_size ?? '1') === '2')>2</option>
            <option value="3" @selected((string) old('grid_image_size', $project->grid_image_size ?? '1') === '3')>3</option>
        </select>
        @error('grid_image_size')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="is_active" class="block text-sm font-medium mb-1">Estado</label>
        <select id="is_active" name="is_active"
            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 p-2" required>
            <option value="1" @selected(old('is_active', (int) ($project->is_active ?? 1)) === 1)>Activo</option>
            <option value="0" @selected(old('is_active', (int) ($project->is_active ?? 1)) === 0)>Inactivo</option>
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">Servicios Asociados</label>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
            @forelse ($services as $service)
                <label for="" class="flex items-center gap-2 text-sm border border-gray-200 dark:border-gray-700 rounded-md p-2">
                    <input
                        type="checkbox"
                        name="service_ids[]"
                        value="{{ $service->id }}"
                        @checked( in_array($service->id, $selectedServices) )
                    >
                    <span>{{$service->name}}</span>
                </label>
            @empty
                <p class="text-sm text-gray-500 md:col-span-3">No hay servicios creados.</p>
            @endforelse
        </div>
        @error('service_ids')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
        @error('service_ids.*')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

@if ($isEdit)
    <div class="my-8 border-t border-gray-200 dark:border-gray-700"></div>

    <div class="space-y-4" x-data="{ showBlockType: false, selectedContentType: '' }">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Bloques</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Agrega bloques adicionales dentro del mismo formulario.
                </p>
            </div>

            <button
                @click="showBlockType = true"
                type="button"
                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-slate-300"
            >
                Agregar bloque
            </button>
        </div>

        {{-- El formulario que mostrará los bloques de la BD --}}
        <div class="space-y-6">
            @foreach ($project->contentBlocks as $index => $block)
                <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                    <div class="mb-4">
                        <h3 class="text-base font-medium text-gray-800 dark:text-gray-100">
                            Bloque {{ $loop->iteration }}
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 gap-4" x-data="{ selectedContentType: '{{ $block->type }}' }">
                        <div>
                            <label class="mb-1 block text-sm font-medium" for="existing_block_content_type_{{ $loop->iteration }}">
                                Tipo de Contenido
                            </label>

                            <select
                                x-model="selectedContentType"
                                id="existing_block_content_type_{{ $loop->iteration }}"
                                name="block_content_types[]"
                                class="w-full rounded-md border-gray-300 p-2 dark:border-gray-700 dark:bg-gray-900"
                            >
                                <option value="">Elige el tipo de contenido</option>
                                <option value="title">Título</option>
                                <option value="content">Texto</option>
                                <option value="image_path">Imagen</option>
                            </select>
                        </div>

                        <div x-show="selectedContentType === 'title'">
                            <label class="mb-1 block text-sm font-medium" for="existing_block_title_{{ $loop->iteration }}">
                                Título
                            </label>

                            <input
                                id="existing_block_title_{{ $loop->iteration }}"
                                name="block_titles[]"
                                type="hidden"
                                class="w-full rounded-md border-gray-300 p-2 dark:border-gray-700 dark:bg-gray-900"
                                value="{{ $block->title }}"
                            >

                            <div
                                id="block_title_editor_{{ $loop->iteration }}"
                                data-quill-editor
                                data-quill-input="#existing_block_title_{{ $loop->iteration }}"
                                data-quill-toolbar="title"
                            >
                            </div>
                        </div>

                        <div x-show="selectedContentType === 'content'">
                            <label class="mb-1 block text-sm font-medium" for="existing_block_content_{{ $loop->iteration }}">
                                Texto enriquecido
                            </label>

                            <input
                                id="existing_block_content_{{ $loop->iteration }}"
                                name="block_contents[]"
                                type="hidden"
                                class="w-full rounded-md border-gray-300 p-2 dark:border-gray-700 dark:bg-gray-900"
                                value="{{$block->content}}"
                            />

                            <div
                                id="block_content_editor_{{ $loop->iteration }}"
                                data-quill-editor
                                data-quill-input="#existing_block_content_{{ $loop->iteration }}"
                                data-quill-toolbar="content"
                            >
                            </div>
                        </div>

                        <div x-show="selectedContentType === 'image_path'">
                            <label class="mb-1 block text-sm font-medium" for="existing_block_image_{{ $loop->iteration }}">
                                Imagen
                            </label>

                            <div class="mt-2">
                                <img
                                    src="{{ Storage::url($block->image_path) }}"
                                    class="h-20 w-auto rounded-md m-2"
                                >
                            </div>

                            <input
                                id="existing_block_image_{{ $loop->iteration }}"
                                name="block_images[]"
                                type="file"
                                accept="image/*"
                                class="w-full rounded-md border-gray-300 p-2 dark:border-gray-700 dark:bg-gray-900"
                            >
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Formulario para crear nuevos bloques --}}
        <div class="space-y-6">
            <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                <div class="mb-4">
                    <h3 class="text-base font-medium text-gray-800 dark:text-gray-100">
                        Bloque  {{ $project->contentBlocks->count() + 1 }}
                    </h3>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <div x-show="showBlockType">
                        <label class="mb-1 block text-sm font-medium" for="block_content_type">
                            Tipo de Contenido
                        </label>

                        <select
                            x-model="selectedContentType"
                            id="block_content_type"
                            name="block_content_types[]"
                            class="w-full rounded-md border-gray-300 p-2 dark:border-gray-700 dark:bg-gray-900"
                        >
                            <option value="">Elige el tipo de contenido</option>
                            <option value="title">Título</option>
                            <option value="content">Texto</option>
                            <option value="image_path">Imagen</option>
                        </select>
                    </div>

                    <div x-show="selectedContentType === 'title'">
                        <label class="mb-1 block text-sm font-medium" for="block_title">
                            Título
                        </label>

                        <input
                            id="block_title"
                            name="block_titles[]"
                            type="hidden"
                            class="w-full rounded-md border-gray-300 p-2 dark:border-gray-700 dark:bg-gray-900"
                        >

                        <div
                            id="block_title_editor"
                            data-quill-editor
                            data-quill-input="#block_title"
                            data-quill-toolbar="title"
                        >
                        </div>

                    </div>

                    <div x-show="selectedContentType === 'content'">
                        <label class="mb-1 block text-sm font-medium" for="block_content">
                            Contenido
                        </label>

                        <input
                            id="block_content"
                            name="block_contents[]"
                            type="hidden"
                            class="w-full rounded-md border-gray-300 p-2 dark:border-gray-700 dark:bg-gray-900"
                        />

                        <div
                            id="block_content_editor"
                            data-quill-editor
                            data-quill-input="#block_content"
                            data-quill-toolbar="content"
                        >
                        </div>
                    </div>

                    <div x-show="selectedContentType === 'image_path'">
                        <label class="mb-1 block text-sm font-medium" for="block_image">
                            Imagen
                        </label>

                        <input
                            id="block_image"
                            name="block_images[]"
                            type="file"
                            accept="image/*"
                            class="w-full rounded-md border-gray-300 p-2 dark:border-gray-700 dark:bg-gray-900"
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="mt-6 flex gap-3">
    <button type="submit"
        class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white font-medium">{{ $isEdit ? 'Actualizar' : 'Crear' }}</button>
    <a href="{{ route('admin.projects.index') }}"
        class="px-4 py-2 rounded-md border border-gray-300 dark:border-gray-700">Cancelar</a>
</div>