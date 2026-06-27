
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="loginModalLabel">Login to weDiscuss Account</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal">
        
          </button>
        </div>
         <form action="_handleLogin.php" method="post">
              <div class="modal-body">
                      <div class="form-group">
                          <label for="exampleInputEmail1" class="my-2">Username</label>
                          <input type="text" class="form-control" id="loginUser" name="loginUser" aria-describedby="emailHelp">
                      </div>
                      <div class="form-group" style="margin-top: 20px;">
                          <label for="exampleInputPassword1" class="my-2">Password</label>
                          <input type="password" class="form-control" id="loginPassword" name="loginPassword">
                      </div>
                       
                      <button type="submit" class="btn btn-dark" style="margin-top: 20px;">Login</button>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button> 
              </div>
                  </form>
      </div>
    </div>
  </div>
  




