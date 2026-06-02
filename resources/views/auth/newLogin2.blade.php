<html>
    <body>
        <form action="/login-post" method="post">
            @CSRF
            <input name='mobile'>
            <button type="submit">login</button>
        </form>
    </body>
</html>