<form id="quickExpenseForm">
    @csrf

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Date <span class="text-danger">*</span></label>
            <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Montant (XOF) <span class="text-danger">*</span></label>
            <input type="number" name="amount" step="0.01" class="form-control" placeholder="0.00" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Catégorie <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select" required>
            <option value="">Sélectionnez une catégorie</option>
            @foreach(\App\Models\Category::where('type', 'expense')->get() as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Description <span class="text-danger">*</span></label>
        <input type="text" name="description" class="form-control" placeholder="Ex: Courses au supermarché" required>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Compte <span class="text-danger">*</span></label>
            <select name="account_id" class="form-select" required>
                <option value="">Sélectionnez un compte</option>
                @foreach(\App\Models\Account::all() as $account)
                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Membre</label>
            <select name="member_id" class="form-select">
                <option value="">Qui a payé ? (optionnel)</option>
                @foreach(\App\Models\Member::all() as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</form>
