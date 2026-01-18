<html>
    <head>
        <title>Signup Form</title>
        <style>
            form {
                max-width: 400px;
                margin: auto;
                padding: 1em;
                border: 1px solid #CCC;
                border-radius: 1em;
            }
            label {
                margin-top: 1em;
                display: block;
            }
            input {
                width: 100%;
                padding: 0.5em;
                margin-top: 0.5em;
            }
            button {
                margin-top: 1em;
                padding: 0.7em;
                width: 100%;
                background-color: #28a745;
                color: white;
                border: none;
                border-radius: 0.3em;
            }
        </style>
    </head>
    <body>
        
        <form method="POST" action="/submit-form">
            <h1>Signup Form</h1>
            @csrf
            <label for="name">Full Name:</label><br>
            <input type="text" name="name" placeholder="Full Name" required><br>
            
            <label for="father_name">Father's Name:</label><br>
            <input type="text" name="father_name" placeholder="Father's Name" required><br>

            <label for="username">Username:</label><br>
            <input type="text" name="username" placeholder="Username" required><br>
            
            <label for="email">Email:</label><br>
            <input type="email" name="email" placeholder="Email" required><br>
            
            <button type="submit">Sign Up</button>
        </form>
    </body>
</html>