<?php include('includes/header.php'); ?>
<?php 
require_once 'connect.php';
?>





<div class="col-md-8 col-xs-12 col-sm-12 ">
            <div class="container-fluid">
                    <div class="row">
                             
                             <div class="card-header">
                <h4>
                    Contact List
                 
                </h4>
            </div>
                             <table class="table table-bordered table-striped" id="andy">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>email</th>
                        <th>subject</th>
                        <th>message</th>
                        <th>Date</th>
                        <th>Action</th>
                        
                    </tr>
                </thead>
                <tbody>
                <?php
                                        
                                        // Query to fetch users
                                       $query = "SELECT * FROM contact ";
                                       
                                       // Fetch all users for current page
                                        $users = $DB_con->query($query)->fetchAll();
                                       $sn=1;
                                        foreach ($users as $key => $user): ?>
                                         <?php $adminid=  $user['id'];
                                          $status=  $user['status'];
                                         ?>    
                                               <tr>
                                                   <td><?php echo $sn; ?></td> 
                                                   <td><?php echo $user['name'];?></td> 
                                                   <td><?php echo $user['email'];?></td> 
                                                   <td><?php echo $user['subject'];?></td>
                                                   <td><?php echo $user['message'];?></td>
                                                  
                                                   <td><?php echo $user['date'];?></td>
                                                   
                                                   
                                                   
                                                   
                                                   
                                                   
                                                   
                                                    <td>  <?php
                                                   if ($status =='0'){
                                                       ?>
                                                        <a href="updatecontact.php?adminid=<?php echo $adminid; ?>"><button name="btn-signup" type="submit" class="btn btn-success" onClick="return confirm('Are you sure you want to Update this admin?')">Update</button></a>
                                                       <?php
                                                   }
                                                   else{
                                                       ?>
                                                   
                                                   <?php
                                                   }
                                                   ?>
                                                   
                                                   
                                                   
                                                   
                                                        <a href="deletecontact.php?adminid=<?php echo $adminid; ?>"><button name="btn-signup" type="submit" class="btn btn-danger" onClick="return confirm('Are you sure you want to delete this admin?')" >Delete </button></a>
                                                        
                                                        
                                                
                                               
                                               
                                               
                                                            </td>
                                               
                                               
                                               
                                               
                                                   
                                                   
                                                   
                                                   
                                                   
                                                   
                                        
                                               </tr>
                                               <?php 
                                               $sn++;
                                               endforeach;
                                               
                                                ?>
                </tbody>
            </table>





                             
                    
                </div>
		</div>
</div>


<script src="https://code.jquery.com/jquery-3.7.0.js" ></script>
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script>
  new DataTable('#andy');
  </script>
<?php include('includes/footer.php'); ?>