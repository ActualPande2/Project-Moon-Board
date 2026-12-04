<dialog
    class="discussion-report-dialog"
    data-report-dialog
    aria-labelledby="report-dialog-title"
    @if ($errors->hasAny(['report', 'reportable_type', 'reportable_id', 'reason', 'details'])) data-report-open-on-load @endif
>
    <header class="discussion-report-dialog__header">
        <div>
            <p class="discussion-kicker">COMMUNITY SAFETY</p>
            <h2 id="report-dialog-title">Report <span data-report-label>content</span></h2>
        </div>
        <button class="discussion-report-dialog__close" type="button" data-report-close aria-label="Close report form">×</button>
    </header>

    <form action="{{ route('reports.store') }}" method="POST" class="discussion-report-dialog__form">
        @csrf
        <input type="hidden" name="reportable_type" value="{{ old('reportable_type') }}" data-reportable-type-input>
        <input type="hidden" name="reportable_id" value="{{ old('reportable_id') }}" data-reportable-id-input>

        @error('report')
            <p class="discussion-form-error" role="alert">{{ $message }}</p>
        @enderror

        <label class="discussion-report-dialog__field" for="report-reason">
            Reason
            <select id="report-reason" class="theatre-input" name="reason" required>
                <option value="">Choose a reason</option>
                <option value="spam" @selected(old('reason') === 'spam')>Spam or misleading</option>
                <option value="harassment" @selected(old('reason') === 'harassment')>Harassment</option>
                <option value="hate" @selected(old('reason') === 'hate')>Hate or abuse</option>
                <option value="inappropriate" @selected(old('reason') === 'inappropriate')>Inappropriate content</option>
                <option value="other" @selected(old('reason') === 'other')>Other</option>
            </select>
            @error('reason')
                <span class="discussion-form-error">{{ $message }}</span>
            @enderror
        </label>

        <label class="discussion-report-dialog__field" for="report-details">
            Additional details (optional)
            <textarea id="report-details" class="theatre-input" name="details" rows="4" maxlength="1000" placeholder="Add context for the moderators">{{ old('details') }}</textarea>
            @error('details')
                <span class="discussion-form-error">{{ $message }}</span>
            @enderror
        </label>

        @error('reportable_type')
            <span class="discussion-form-error">{{ $message }}</span>
        @enderror
        @error('reportable_id')
            <span class="discussion-form-error">{{ $message }}</span>
        @enderror

        <footer class="discussion-report-dialog__actions">
            <button class="theatre-action theatre-action--ghost" type="button" data-report-close>Cancel</button>
            <button class="theatre-action" type="submit">Submit report</button>
        </footer>
    </form>
</dialog>
