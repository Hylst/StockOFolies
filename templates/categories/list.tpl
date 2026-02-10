{extends file="layouts/base.tpl"}

{block name="content"}
    <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-tags me-2"></i>
            Catégories
        </h1>
        <a href="index.php?ctrl=category&action=create" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Nouvelle catégorie
        </a>
    </div>

    {* Table des produits *}
    <div class="card">
        <div class="card-body">
            {if $categories}
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Catégorie parente</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {foreach $categories as $category}
                                <tr>
                                    <td>
                                        <code class="text-muted">{$category->getName()}</code>
                                    </td>
                                    <td>
                                        <code class="text-muted">{if $category->getParent_Id()} {$category->getParent()->getName()} {/if}</code>
                                    </td>
                                    <td class="text-end">
                                    {*
                                        <div class="btn-group btn-group-sm">
                                            <a href="/products/view/{$product.prd_id}" class="btn btn-outline-info" 
                                            title="Voir">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="/products/edit/{$product.prd_id}" class="btn btn-outline-primary" 
                                            title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="/movements/add?product={$product.prd_id}" class="btn btn-outline-secondary" 
                                            title="Mouvement">
                                                <i class="bi bi-arrow-left-right"></i>
                                            </a>
                                            {if $user.usr_role == 'MANAGER'}
                                                <button type="button" class="btn btn-outline-danger" 
                                                        onclick="confirmDelete({$product.prd_id}, '{$product.prd_designation}')" 
                                                        title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            {/if}
                                        </div>
                                    *}
                                    </td>
                                </tr>
                            {/foreach}
                        </tbody>
                    </table>
                </div>
            {/if}
        </div>
    </div>
</div>

{/block}
