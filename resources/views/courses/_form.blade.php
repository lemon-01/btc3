@php
    $course = $course ?? null;
@endphp

<div class="grid grid-2">
    <div>
        <label class="label">Tên khóa học</label>
        <input type="text" name="name" class="input" value="{{ old('name', $course?->name) }}" required>
    </div>
    <div>
        <label class="label">Giá</label>
        <input type="number" name="price" step="0.01" min="0.01" class="input" value="{{ old('price', $course?->price) }}" required>
    </div>
</div>

<div class="grid grid-2">
    <div>
        <label class="label">Trạng thái</label>
        <select name="status" class="select" required>
            <option value="draft" @selected(old('status', $course?->status) === 'draft')>draft</option>
            <option value="published" @selected(old('status', $course?->status) === 'published')>published</option>
        </select>
    </div>
    <div>
        <label class="label">Ảnh khóa học</label>
        <input type="file" name="image" class="input" {{ $course ? '' : 'required' }}>
    </div>
</div>

<div>
    <label class="label">Mô tả</label>
    <textarea name="description" rows="5" class="textarea">{{ old('description', $course?->description) }}</textarea>
</div>

<div style="margin-top: 14px; display:flex; gap: 10px;">
    <button type="submit" class="btn btn-primary">Lưu</button>
    <a href="{{ route('courses.index') }}" class="btn btn-outline">Hủy</a>
</div>
