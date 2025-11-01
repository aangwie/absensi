  </main>
  <!-- jQuery and DataTables, SweetAlert2 and admin JS (local vendor) -->
  <script src="../assets/vendor/jquery.min.js"></script>
  <script src="../assets/vendor/jquery.dataTables.min.js"></script>
  <script src="../assets/vendor/dataTables.responsive.min.js"></script>
  <script src="../assets/vendor/sweetalert2.min.js"></script>
  <script src="../assets/vendor/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/chart.min.js"></script>
  <script src="../assets/js/admin.js"></script>

  <!-- Global hidden delete form (fallback if JS wants to submit) -->
  <form id="global-delete-form" method="post" style="display:none">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="delete" id="global-delete-id" value="">
  </form>
</body>
</html>
