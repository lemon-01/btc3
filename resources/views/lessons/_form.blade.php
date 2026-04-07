@php
    $lesson = $lesson ?? null;
@endphp

<div class="grid grid-2">
    <div>
        <label class="label">Tiêu đề</label>
        <input type="text" name="title" class="input" value="{{ old('title', $lesson?->title) }}" required>
    </div>
    <div>
        <label class="label">Thứ tự</label>
        <input type="number" name="order" class="input" min="1" value="{{ old('order', $lesson?->order ?? 1) }}" required>
    </div>
</div>

<div>
    <label class="label">Video URL</label>
    <input type="url" name="video_url" class="input" value="{{ old('video_url', $lesson?->video_url) }}">
</div>

<div>
    <label class="label">Nội dung</label>
    <textarea name="content" rows="8" class="textarea" required>{{ old('content', $lesson?->content) }}</textarea>
</div>

<div style="margin-top: 14px; display:flex; gap: 10px;">
    <button type="submit" class="btn btn-primary">Lưu</button>
    <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-outline">Hủy</a>
</div>
