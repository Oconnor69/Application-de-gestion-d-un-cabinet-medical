<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<style>
  i{
    font-size: 15px;
    padding: 5px;
}
.colc{
    background-image: url('https://tse4.mm.bing.net/th?id=OIP.fCHaIO61OUGAjncvoNtD4AHaFj&pid=Api&P=0&h=220');
    background-size: cover;
}

</style>
<body >
 <div class="colc">
  {{-- <x-navbar></x-navbar> --}}
  <div class="container mt-2 " style="border-radius: 5px; border: 2px solid rgba(0, 0, 0, 0.163);">
   
      <div class="row " style=" backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(8px); z-index: 2;">
          <div class="col-md-7">
              <div class="container m-5   p-5">
                  <div class="row row-cols-auto  ">
                      <div class="col p-0 ">
                        <img src="{{ asset($doctor->profileimage) }}" alt="Image Alt Text"
                          width="150px" height="150px" id="img" alt="" class="img-thumbnail"">
                      </div>
                      <div class="col-8 mt-1">
                          <div style="display: flex; gap: 10px; ">
                              <span class="text text-light text-capitalize text-bold"><h5>{{$doctor->nom	}}</h5></span>
                              <span class="text text-light text-capitalize text-bold"><h5>{{$doctor->prenom	}}</h5></span>
                            </div>
                           
                            <p  class="bg-info p-2 rounded" style="width: fit-content;">Ce médecin est vérifié, confirmant ainsi son identité et ses qualifications médicales.</p>
                            <div style="display: flex; gap: 10px; ">
                              <span class="text text-light text-capitalize ">{{$doctor->ville->libelle}}</span>
                              <span class="text text-light text-capitalize "><i class="fa-solid fa-tree-city"></i></span>
                              <span class="text text-light text-capitalize ">{{$doctor->departement->libelle}}</span>
                              <span class="text text-light text-capitalize "><i class="fa-solid fa-user-nurse"></i></span>
                              
                            </div>
                            
                      </div>
                      <div class="col-11 mt-5">
                          <div style="display: flex; gap: 10px; ">
                              <span class="text text-light text-capitalize "><i class="fa-solid fa-circle-check"></i></span>
                              <span class="text text-light text-capitalize ">Ce médecin est vérifié pour garantir un service de qualité supérieure.</i></span>

                             
                            </div>


                      </div>
                      <div class="col-11 mt-2">
                          <div style="display: flex; gap: 10px; ">
                              <span class="text text-light text-capitalize "><i class="fa-solid fa-envelope"></i></i></span>
                              <span class="text text-light text-capitalize ">{{$doctor->email}} </i></span>

                              
                            </div>


                      </div>
                      
                      <div class="col-11 mt-5">
                          <h5 class="bg-info p-2 rounded" style="width: fit-content;">Expert in:</h5>
                          <div style="display: flex; gap: 10px;  " class="mt-3">
                              <span class="text text-light text-capitalize "><i class="fa-solid fa-building"></i></i></span>
                              <span class="text text-light text-capitalize ">{{$departement->libelle}}</i></span>

                              
                            </div>


                      </div>
                      <div class="col-11 mt-5">
                          <h5  class="bg-info p-2 rounded" style="width: fit-content;">À propos de moi</h5>
                          <div style="display: flex; gap: 10px;  " class="mt-3">
                              <span class="text text-light text-capitalize ">
                                {{$doctor->description}}
                              </i></span>

                              
                            </div>


                      </div>
                      
                      
                      
                 </div>
                 </div>
              </div>
          
          <div class="col-md-5">
              <div class="container mt-3 d-flex justify-content-center">

                  <div class="card p-3">
      
                      <div class="d-flex align-items-center">
      
                          <div class="image">
                            <img src="{{ asset($doctor->profileimage) }}" alt="Image Alt Text"
                            width="150px" height="150px" id="img" alt="" class="img-thumbnail"">
                      </div>
      
                      <div class="ml-3 w-100">
                          
                        
      
                         @forelse ($online as $last_seen)
                         <div>
                             <span>{{ $last_seen >= now() ? 'Online' : 'Offline' }}</span>
                             @if ($last_seen < now())
                                 <span>Last seen: {{ Carbon\Carbon::parse($last_seen)->diffForHumans() }}</span>
                             @endif
                         </div>
                     @empty
                         <p>No doctors online.</p>
                     @endforelse
                     
                     

                
                          
                        
                         <div class="button mt-2 d-flex flex-row align-items-center">
      
                          <a class="btn btn-sm btn-outline-primary w-100" id="btn" href="{{route('show_contact_page',$doctor->id)}}">contact me</a>
      
                             
                         </div><hr><br>
                          
      
                      </div>
      
                          
                      </div>
                    
                   
               </div>
               
               
          </div>
          
          
      </div>
      
      
       <br>


       
      
    
</section><br>

<style>
    
  .container1{
    align-items: center;
    justify-content: center;
    margin-top: 80px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    flex-wrap: wrap;
    width: 100%

}
 
span > button{
    border: none;
    border-radius: 50%;
    padding: 8px;
    cursor: pointer;
}
.container1 > div{
    background-color: white;
    max-width: 80%;
    min-width: 80%;
    border: 10px solid whitesmoke;
    border-radius: 5px;
    box-shadow: 3px 3px 3px rgb(221, 199, 241);
    padding: 6px;
}
.container1 > .inp >input{
    width: 80%;
    height: 30px;
    /* border-radius: 5px; */
    border: none;
    outline: none;
    transform:all 1s cubic-bezier(0.165, 0.84, 0.44, 1);


}
.container1 > .inp >button{
    width: 10%;
    height: 30px;
    margin-left: 10px;
    /* border-radius: 5px; */
   background: rgba(0, 0, 255, 0.57);
   border: none;
   border-radius: 5px;
   color: aliceblue;
   cursor: pointer;
}
.container1 > .inp >input:focus{
    border-bottom: 1px blue solid;
    outline: blue;

}
.container1 > .inp {
    width: 80%;
    margin: 20px;
}
button{
    background-color: transparent;
    color: blue;
    border:none;
}
button:active{
    background-color: transparent;
    color: red;
    border:none;

}
</style>

              
  </div>
 </div>
</body>
</html>