<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$pageTitle|default:"Stock'o Folie"} - Stock'o Folie</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/custom.css">
    
    {block name="styles"}{/block}
</head>
<body>
    
        {include file="partials/header.tpl"}
        
        <div class="container-fluid">
            <div class="row">
                {include file="partials/sidebar.tpl"}
                
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <div class="py-4">
                        
                        {block name="content"}{/block}
                            
                    </div>
                </main>
            </div>
        </div>
        
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="/assets/js/app.js"></script>
    
    {block name="scripts"}{/block}
</body>
</html>
