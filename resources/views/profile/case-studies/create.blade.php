<title>{{ isset($caseStudy) ? 'Edit Case Study' : 'Add Case Study' }} - Seeon Green Energy</title>

<x-app-layout>
    <div class="py-0">
        <div class="container-fluid">
            <div class="row min-vh-100">

                @include('admin-sidebar')

                <main class="col-12 col-md-9 col-lg-10 bg-white p-4">

                    <!-- Breadcrumb -->
                    <div class="card border rounded mb-3">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">
                                {{ isset($caseStudy) ? 'Edit Case Study' : 'Add Case Study' }}
                            </h5>

                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('dashboard') }}">Dashboard</a>
                                    </li>

                                    <li class="breadcrumb-item">
                                        <a href="{{ route('admin.case-studies.index') }}">
                                            Case Studies
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item active">
                                        {{ isset($caseStudy) ? 'Edit' : 'Create' }}
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>


                    <div class="card border rounded">

                        <div class="card-header text-white" style="background:linear-gradient(90deg,#0A5BD8,#22A447);">

                            <h5 class="mb-0">
                                {{ isset($caseStudy) ? 'Edit Case Study' : 'Create New Case Study' }}
                            </h5>

                        </div>

                        <div class="card-body">

                            @if (isset($caseStudy))
                                <form action="{{ route('admin.case-studies.update', $caseStudy->id) }}" method="POST"
                                    enctype="multipart/form-data">

                                    @method('PUT')
                                @else
                                    <form action="{{ route('admin.case-studies.store') }}" method="POST"
                                        enctype="multipart/form-data">
                            @endif

                            @csrf

                            <div class="row">

                                <!-- Title -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Project Title *</label>

                                    <input type="text" id="title" name="title" class="form-control"
                                        value="{{ old('title', $caseStudy->title ?? '') }}" required>
                                </div>

                                <!-- Slug -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Slug</label>

                                    <input type="text" id="slug" name="slug" class="form-control"
                                        value="{{ old('slug', $caseStudy->slug ?? '') }}">
                                </div>

                                <!-- Location -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Location</label>

                                    <input type="text" name="location" class="form-control"
                                        value="{{ old('location', $caseStudy->location ?? '') }}">
                                </div>

                                <!-- Project Type -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Project Type</label>

                                    <input type="text" name="project_type" class="form-control"
                                        value="{{ old('project_type', $caseStudy->project_type ?? '') }}">
                                </div>

                                <!-- Capacity -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Capacity (KW)</label>

                                    <input type="number" name="capacity_kw" class="form-control"
                                        value="{{ old('capacity_kw', $caseStudy->capacity_kw ?? '') }}">
                                </div>

                                <!-- Industry -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Industry</label>

                                    <input type="text" name="industry" class="form-control"
                                        value="{{ old('industry', $caseStudy->industry ?? '') }}">
                                </div>

                                <!-- Completion Time -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Completion Time</label>

                                    <input type="text" name="completion_time" class="form-control"
                                        value="{{ old('completion_time', $caseStudy->completion_time ?? '') }}">
                                </div>

                                <!-- Image -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Image</label>

                                    <input type="file" class="form-control" name="image">

                                    @if (isset($caseStudy) && $caseStudy->image)
                                        <div class="mt-2">
                                            <img src="{{ asset($caseStudy->image) }}" width="150"
                                                class="rounded shadow">
                                        </div>
                                    @endif
                                </div>

                                <!-- Status -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>

                                    <select class="form-select" name="status">

                                        <option value="1"
                                            {{ old('status', $caseStudy->status ?? 1) == 1 ? 'selected' : '' }}>
                                            Active
                                        </option>

                                        <option value="0"
                                            {{ old('status', $caseStudy->status ?? 1) == 0 ? 'selected' : '' }}>
                                            Inactive
                                        </option>

                                    </select>
                                </div>

                                <!-- Features -->
                                <div class="col-12">
                                    <hr>
                                    <h5>Project Features</h5>
                                </div>

                                @for ($i = 0; $i < 6; $i++)
                                    <div class="col-md-6 mb-3">
                                        <label>Feature {{ $i + 1 }}</label>

                                        <input type="text" class="form-control" name="features[]"
                                            value="{{ old('features.' . $i, $caseStudy->features[$i] ?? '') }}">
                                    </div>
                                @endfor


                                <!-- Overview -->
                                <div class="col-12 mb-3">
                                    <label class="form-label">Overview</label>

                                    <textarea name="overview" id="summernote" rows="10" class="form-control">{{ old('overview', $caseStudy->overview ?? '') }}</textarea>
                                </div>
                                <!-- Meta Title -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Meta Title</label>

                                    <input type="text" name="meta_title" class="form-control"
                                        value="{{ old('meta_title', $caseStudy->meta_title ?? '') }}">
                                </div>

                                <!-- Canonical URL -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Canonical URL</label>

                                    <input type="text" name="canonical_url" class="form-control"
                                        value="{{ old('canonical_url', $caseStudy->canonical_url ?? '') }}">
                                </div>

                                <!-- Meta Description -->
                                <div class="col-12 mb-3">
                                    <label class="form-label">Meta Description</label>

                                    <textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $caseStudy->meta_description ?? '') }}</textarea>
                                </div>

                                <!-- Meta Keywords -->
                                <div class="col-12 mb-3">
                                    <label class="form-label">Meta Keywords</label>

                                    <textarea name="meta_keywords" rows="2" class="form-control"
                                        placeholder="solar project, rooftop solar, industrial solar">
                                      {{ old('meta_keywords', $caseStudy->meta_keywords ?? '') }}</textarea>
                                </div>

                                <!-- OG Title -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">OG Title</label>

                                    <input type="text" name="og_title" class="form-control"
                                        value="{{ old('og_title', $caseStudy->og_title ?? '') }}">
                                </div>

                                <!-- OG Description -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">OG Description</label>

                                    <input type="text" name="og_description" class="form-control"
                                        value="{{ old('og_description', $caseStudy->og_description ?? '') }}">
                                </div>

                            </div>


                            <div class="text-end mt-4">

                                <button class="btn px-5"
                                    style="background:linear-gradient(90deg,#0A5BD8,#22A447);color:white;">

                                    {{ isset($caseStudy) ? 'Update Case Study' : 'Create Case Study' }}

                                </button>

                            </div>

                            </form>

                        </div>

                    </div>

                </main>

            </div>
        </div>
    </div>
</x-app-layout>


<script>
    function generateSlug(text) {
        return text
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }

    $("#title").keyup(function() {

        $("#slug").val(
            generateSlug($(this).val())
        );

    });
</script>
