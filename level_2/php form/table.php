<table border="1">
    <tr>
        <td>name</td>
        <td>email</td>
        <td>subject</td>
        <td>message</td>
    </tr>
    <tr>
        <td><?php echo $_GET['name'] ?></td>
        <td><?php echo $_GET['email'] ?></td>
        <td><?= $_GET['subject'] ?></td>
        <td><?= $_GET['message'] ?></td>
    </tr>
</table>