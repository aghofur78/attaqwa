<script>
window.onerror = function(message, source, lineno, colno, error) {
    let err = `JS Error: ${message} at ${source}:${lineno}:${colno}`;
    fetch((typeof window.BASE_URL !== "undefined" ? window.BASE_URL : "") + '/log_js_error.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'error=' + encodeURIComponent(err)
    });
};
</script>
