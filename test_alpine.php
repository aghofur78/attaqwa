<?php
// test
?>
<html><script src='https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js' defer></script><body>
<div x-data="{ myData: [1,2,3] }">
    <div x-data="testFn('myData')">
        <span x-text="myList.length"></span>
    </div>
</div>
<script>
function testFn(name) {
    return {
        get myList() { return this[name] || []; }
    }
}
</script>
</body></html>
