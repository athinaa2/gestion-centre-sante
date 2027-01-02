<form class="card form-card" method="GET" action="{{ $action }}">
    <input type="hidden" name="status" value="{{ $status }}">
    @if ($errors->any())
        <p class="field-error" role="alert">{{ $errors->first() }}</p>
    @endif
    <div class="form-row">
        <div class="field">
            <label for="f_exam">Examen</label>
            <select id="f_exam" name="exam_type_id">
                <option value="">Tous</option>
                @foreach ($exams as $exam)
                    <option value="{{ $exam->id }}" @selected(($filters['exam_type_id'] ?? null) == $exam->id)>{{ $exam->name }}</option>
                @endforeach
            </select>
        </div>
        @isset($doctors)
            <div class="field">
                <label for="f_doctor">Médecin</label>
                <select id="f_doctor" name="doctor_id">
                    <option value="">Tous</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" @selected(($filters['doctor_id'] ?? null) == $doctor->id)>Dr. {{ $doctor->name }}</option>
                    @endforeach
                </select>
            </div>
        @endisset
        <div class="field">
            <label for="f_from">Du</label>
            <input id="f_from" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
        </div>
        <div class="field">
            <label for="f_to">Au</label>
            <input id="f_to" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
        </div>
    </div>
    <div class="btn-row">
        <button class="btn btn--primary btn--sm" type="submit">Filtrer</button>
        <a class="btn btn--outline btn--sm" href="{{ $action }}">Réinitialiser</a>
    </div>
</form>
