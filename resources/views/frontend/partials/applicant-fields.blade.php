<div class="fm-grid">
    <label>Name
        <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
    </label>
    <label>Phone
        <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
    </label>
    <label class="fm-wide">Email
        <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
    </label>
    <label class="fm-wide"><span>Your CV <small>(PDF or Word .docx)</small></span>
        <input type="file" name="image" accept=".pdf,.docx" required>
    </label>
</div>
