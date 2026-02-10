{extends file="layouts/base.tpl"}

{block name="content"}
    <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-box me-2"></i>
            Produits
        </h1>
        <a href="index.php?ctrl=product&action=create" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Nouveau produit
        </a>
    </div>

    {* Table des produits *}
    <div class="card">
        <div class="card-body">
            {if $products}
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>EAN</th>
                                <th>Désignation</th>
                                <th>Catégorie(s)</th>
                                <th class="text-center">Stock</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {foreach $products as $product}
                                <tr>
                                    <td>
                                        <code class="text-muted">{$product->getEan_Code()}</code>
                                    </td>
                                    <td>
                                        <strong>{$product->getDesignation()}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"> </span>
                                    </td>
                                    <td class="text-center">
                                        {if $product->getQuantity() == 0}
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle"></i> {$product->getQuantity()}
                                            </span>
                                        {else}
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> {$product->getQuantity()}
                                            </span>
                                        {/if}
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
