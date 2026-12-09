  <div class="wrapper ">
      <?php include_once "./view/admin/menu.php" ?>
      <div class="main-panel">
          <!-- Navbar -->
          <?php include_once "./view/admin/navbar.php"; ?>
          <!-- End Navbar -->
          <div class="content">
              <div class="row">
                  <div class="col-md-12">
                      <div class="card">
                          <div class="card-header">
                              <h4 class="card-title"> Danh mục sách</h4>
                              <a href="?controller=AdminCategory&action=edit" class="btn btn-primary pull-right">Thêm mới</a>
                          </div>
                          <div class="card-body">
                              <?php if (isset($_SESSION["FLASH"]["success"])) { ?>
                                  <div class="alert alert-success">
                                      <?php display_flash_message("success"); ?>
                                  </div>
                              <?php } ?>
                              <div class="table-responsive">
                                  <table class="table">
                                      <thead class=" text-primary">
                                          <th>
                                              Mã danh mục
                                          </th>
                                          <th>
                                              Tên danh mục
                                          </th>
                                          <th>Hành động</th>
                                      </thead>
                                      <tbody>
                                          <?php foreach ($result as $category) { ?>
                                              <tr>
                                                  <td>
                                                      <?php echo $category["cat_id"] ?>
                                                  </td>
                                                  <td>
                                                      <?php echo $category["cat_name"] ?>
                                                  </td>
                                                  <td>
                                                      <a class="btn btn-warning"
                                                          href="?controller=AdminCategory&action=edit&id=<?php echo $category["cat_id"] ?>">
                                                          <i class="fa fa-edit"></i>
                                                      </a>
                                                      <a class="btn btn-danger"
                                                          href="?controller=AdminCategory&action=delete&id=<?php echo $category["cat_id"] ?>">
                                                          <i class="fa fa-close"></i>
                                                      </a>
                                                  </td>
                                              </tr>
                                          <?php } ?>
                                      </tbody>
                                  </table>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <?php include_once "./view/admin/footer.php" ?>
      </div>
  </div>