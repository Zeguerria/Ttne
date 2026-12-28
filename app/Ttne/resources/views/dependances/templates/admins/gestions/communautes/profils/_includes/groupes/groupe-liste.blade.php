
{{-- ==========================================================
    MES TONTINES ET GROUPES
========================================================== --}}

<section class="profile-view" id="profile-groups">

    <div class="p-card p-panel">

        {{-- EN-TÊTE --}}
        <div class="p-panel-header">

            <div>
                <div class="p-kicker">MES COMMUNAUTÉS</div>

                <h3>Mes tontines et groupes</h3>

                <p>
                    Chaque groupe possède son espace indépendant.
                </p>
            </div>

            <span class="p-badge p-badge-cyan">
                {{ $nombreGroupes }} groupe(s)
            </span>

        </div>

        {{-- LISTE DES GROUPES --}}
        <div class="p-group-grid">

            @forelse($groupesUtilisateur as $groupe)

                @include(
                    'dependances.templates.admins.gestions.communautes.profils._includes.groupes.groupe-carte',
                    [
                        'groupe' => $groupe,
                        'emplacement' => 'liste'
                    ]
                )

            @empty

                <div class="p-empty">

                    <i class="fa fa-users"></i>

                    <h4>Aucune tontine pour le moment</h4>

                    <p>
                        Vous n'avez encore rejoint aucun groupe.
                        Vos futures tontines apparaîtront ici.
                    </p>

                </div>

            @endforelse

            {{-- ==================================================
                INVITATIONS ASSOCIÉES AUX GROUPES
            ================================================== --}}

            @include(
                'dependances.templates.admins.gestions.communautes.profils._includes.invitations.invitation-groupe'
            )

        </div>

    </div>

</section>
