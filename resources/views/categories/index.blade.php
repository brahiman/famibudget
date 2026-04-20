@extends('layouts.app')

@section('title', 'Catégories - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Gestion des Catégories</h4>
            <p class="text-muted">Catégories de dépenses et de revenus</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i> Nouvelle catégorie
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Nom de la catégorie</th>
                        <th>Type</th>
                        <th>Couleur</th>
                        <th>Icône</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td class="fw-medium">{{ $category->name }}</td>

                            <!-- Type -->
                            <td>
                                @if($category->type === 'income')
                                    <span class="badge bg-success">Revenu</span>
                                @else
                                    <span class="badge bg-danger">Dépense</span>
                                @endif
                            </td>

                            <!-- Couleur -->
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle border"
                                         style="background-color: {{ $category->color }}; width: 24px; height: 24px;">
                                    </div>
                                    <span class="small text-muted">{{ $category->color }}</span>
                                </div>
                            </td>

                            <!-- Icône -->
                            <td>
                                @if($category->icon)
                                    <i class="{{ $category->icon }} fs-5"></i>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="text-center">
                                <a href="{{ route('categories.edit', $category) }}"
                                   class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Supprimer cette catégorie ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-muted">
                                Aucune catégorie enregistrée pour le moment.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
