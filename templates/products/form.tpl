{extends file="layouts/base.tpl"}

{block name="content"}
    <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">
            <i class="bi bi-box me-2"></i>
            Ajouter un produit
        </h1>
        <a href="index.php?ctrl=product" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Retour à la liste
        </a>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="index.php?ctrl=product&action={if $product->getId()}update/{$produc->getId()}{else}create{/if}">

                    <div class="mb-3">
                        <label for="ean_code" class="form-label">
                            <i class="bi bi-upc-scan me-1"></i>
                            Code EAN13 <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" 
                               id="ean_code" name="ean_code" 

                              {if $product->getId()} value="{$product->getEan_Code()}" {/if}

                               maxlength="13" pattern="[0-9]{13}" required

                               {if $product->getId()}readonly{/if}>
                        <div class="form-text">13 chiffres obligatoires</div>
                        
                    </div>

                    <div class="mb-3">
                        <label for="designation" class="form-label">
                            <i class="bi bi-tag me-1"></i>
                            Désignation <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" 
                               id="designation" name="designation" 
                               {if $product->getId()} value="{$product->getDesignation()|default:''}" {/if}
                               maxlength="60" required>
                    </div>

                    <div class="mb-3">
                        <label for="ctg_id" class="form-label">
                            <i class="bi bi-folder me-1"></i>
                            Catégorie(s) <span class="text-danger">*</span>
                        </label>

                        <select class="form-select" 
                                id="ctg_id" name="ctg_id" required multiple>
                            <option value="">Sélectionnez une catégorie</option>
                            {foreach $categories as $category}
                                <option value="{$category->getId()}" 
                                        {if $product == $category.ctg_id}selected{/if}>
                                    {$category.ctg_name}
                                </option>
                            {/foreach}
                        </select>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>
                            {if $product->getId()}Modifier{else}Créer{/if}
                        </button>
                        <a href="index.php?ctrl=product" class="btn btn-outline-secondary">
                            Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

{/block}
