<?php
include_once "config/database.php";
$obj = new Query();

##get data
$resutl = $obj->getData('users', '*');




##insert data+
$data = array(
    'name' => "joy",
    'email' => "joy@gmail.com",
    'phone' => "88777665548",
);
// $res = $obj->insertData('users', $data);

##delete data
$id=8;
// $res = $obj->deleteData('users','id', $id);



##get data by ID
$resutl = $obj->getDataById('users', '*', 'id', $id);
if($resutl->num_rows>0){
    while($row = $resutl-> fetch_assoc()){

        echo "<pre>";
        print_r($row);
    }
}

##insert update data
$data = array(
    'name' => "jumar",
    'email' => "jumar@gmail.com",
);
$res = $obj->updateData('users', $data, 'id', $id);

?>



  <?php if($resutl->num_rows > 0){ ?>
        <?php while($row = $resutl->fetch_assoc()){ ?>
          <tr>
            <td style="border:1px solid #ccc;padding:8px;"><?php echo $row['name']; ?></td>
            <td style="border:1px solid #ccc;padding:8px;"><?php echo $row['email']; ?></td>
            <td style="border:1px solid #ccc;padding:8px;"><?php echo $row['phone']; ?></td>
            <td style="border:1px solid #ccc;padding:8px;">
              <a href="edit.php?id=<?php echo $row['id']; ?>" style="padding:5px 10px;background:#4CAF50;color:white;text-decoration:none;border-radius:4px;">Edit</a>
              <a href="delete.php?id=<?php echo $row['id']; ?>" style="padding:5px 10px;background:#f44336;color:white;text-decoration:none;border-radius:4px;">Delete</a>
            </td>
          </tr>
        
    <?php }

} ?>