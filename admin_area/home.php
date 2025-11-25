
   


    
    <?php
    include('../includes/connect.php');
    include('../admin_area/functions/common_function.php');


    ?>

    <!DOCTYPE html>
    <html>

    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title></title>
    </head>

    <!-- bootstrp css link  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
    crossorigin="anonymous">


<!-- 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" 
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" 
    crossorigin="anonymous"> -->

    <!-- font awesome link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" 
    integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" 
    crossorigin="anonymous" 
    referrerpolicy="no-referrer" />

    <!--   css file -->
    <link rel="stylesheet" href="../style.css">

    <style>
    .admin_image{
    width:100px;
    object-fit:contain;
    }
    .footer{
      position:absolute;
      bottom:0;
    }
    body{
      overflow-x:hidden;
    }.product_img{
      width: 100px;
      object-fit:contain;
    }
    
    </style>
    <body>
        <!-- navbar --> 
        <div class="container-fluid">
            <!-- first child -->
            <nav class="navbar navbar-expand-lg navbar-light bg-info">
                <div class="container-fluid">
                    <img src="./product_images/store.jpg" alt="" class="logo">
                    <nav class="navbar navbar-expand-lg">
    <ul class="navbar-nav">
    <li class="nav-item">
    <a href="" class="nav-link">Welcome Guest</a>
      </li>
      </ul>
      </nav>
                </div>
            </nav>
            <!-- second child -->
            <div class="bg-light">
                <h3 class="text-center p-2">Manage Delails</h3>
            </div>

    <!-- third child -->

    <div class="row">
    <div class="col-md-11 bg-secondary p-1 d-flex align-items-center">
    <div class="p-3">
    <a href="#"><img src="../images/Users.jpg" class="admin_image" alt=""></a>
      <p class="text-light text-center">Admin Name </p>
    </div>
    <!-- button*10>a-link.text-light.bg-info my-1 -->

      <div class="button text-center">

    <button class="my-3"><a href="insert_product.php" class="nav-link text-light bg-info my-1">Insert Product</a>
    </button>

    <button><a href="home.php?view_products" class="nav-link text-light bg-info my-1">View products</a>
    </button>

    <button>
      <a href="home.php?Insert_Category" class="nav-link text-light bg-info my-1">Insert Category</a>
    </button>

    <button><a href="home.php?view_categories"class="nav-link text-light bg-info my-1">View Categries</a>
    </button>

    <button><a href="home.php?insert_brand" class="nav-link text-light bg-info my-1">Insert Brands</a>
    </button>

    <button><a href="home.php?view_brands" class="nav-link text-light bg-info my-1">View Brands</a>
    </button>

    <button><a href="home.php?list_orders" class="nav-link text-light bg-info my-1">All Orders</a>
    </button>

    <button><a href="home.php?list_payments" class="nav-link text-light bg-info my-1">All Paymants</a>
    </button>

    <button><a href="home.php?list_users" class="nav-link text-light bg-info my-1">List Users</a>
    </button>
    <button><a href="insert_admin.php?insert_admin" class="nav-link text-light bg-info my-1">add admin</a>

    <button><a href="logout.php" class="nav-link text-light bg-info my-1">Logout</a>
    </button>
    </div>

    </div>
    </div>

    <!-- fourth child -->

<div class="container my-5">
        <?php
        if(isset($_GET['Insert_Category'])){
        include('insert_categories.php');
        }
        if(isset($_GET['insert_brand'])){
        include('insert_brands.php');
        }

        if(isset($_GET['view_products'])){
          include('view_products.php');
          }

          if(isset($_GET['edit_products'])){
            include('edit_products.php');
            }

            if(isset($_GET['delete_product'])){
              include('delete_products.php');
              }

              if(isset($_GET['view_categories'])){
                include('view_categories.php');
                }

                if(isset($_GET['view_brands'])){
                  include('view_brands.php');
                  }

                  if(isset($_GET['edit_category'])){
                    include('edit_category.php');
                    }

                  if(isset($_GET['edit_brands'])){
                    include('edit_brands.php');
                    }

                    if(isset($_GET['delete_category'])){
                      include('delete_category.php');
                      }

                      if(isset($_GET['delete_brands'])){
                        include('delete_brands.php');
                        }

                        if(isset($_GET['list_orders'])){
                          include('list_orders.php');
                          }

                          if(isset($_GET['list_payments'])){
                            include('list_payments.php');
                            }

                            if(isset($_GET['list_users'])){
                              include('list_users.php');
                              }

                              if(isset($_GET['delete_users'])){
                                include('delete_users.php');
                                }
                                  if(isset($_GET['delete_orders'])){
                                include('delete_orders.php');
                                }
                               
                                if(isset($_GET['delete_payments'])){
                                  include('delete_payments.php');
                                  }

                                  
                                    if(isset($_GET['insert_admin'])){
                                      include('insert_admin.php');
                                      }
      
    
        ?>
</div>

   <!-- last chikd-->
      <!-- include footer -->
      <!-- <div class="bg-info p-3 text-center footer">
    <p>All rights reserved @- Designed by Mohammed-2025</p>
 </div> -->
      <?php include('../includes/footer.php');?> 

</div>
<!-- bootsbrap jjs link -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
        crossorigin="anonymous"></script>

        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

</body>
</html>