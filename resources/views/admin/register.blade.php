<style>
    h2{
        font-size: 20px;
        text-align: center;
    }

    form{
        width: 300px;
        height: 300px;
        margin-left:30%;
        border: 2px solid grey;
        border-radius: 10px;
        background-color: grey;
        color: white;

        input{
           margin-top: 20px;
           width: 90%;
           height:30px;
           font-size: 20px;
        }
    }
</style>

<h2>Admin Register</h2>

<form method="POST" action="/admin/register">
    @csrf

    <input type="text" name="admin_name" placeholder="Admin Name"><br>

    <input type="text" name="employee_id" placeholder="Employee ID"><br>

    <select name="role" style="margin-top: 20px;">
        <option value="SuperAdmin">SuperAdmin</option>
        <option value="RegionalManager">RegionalManager</option>
    </select><br>

    <input type="password" name="password" placeholder="Password"><br>

    <button type="submit" style="margin-top: 20px; margin-left:50%;">Register</button>
</form>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif