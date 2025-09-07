  <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/admin.min.js"></script>
    <script>
    document.querySelector('.form-inline').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission
        const query = this.querySelector('input[type="search"]').value;
        // Implement your search logic here, e.g., redirect to a search results page
        console.log('Searching for:', query);
        // Example: window.location.href = `search_results.php?query=${query}`;
    });
</script>
