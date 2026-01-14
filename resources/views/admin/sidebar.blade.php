<div class="nk-sidebar">           
    <div class="nk-nav-scroll">
        <ul class="metismenu" id="menu">
            <li class="nav-label">Dashboard</li>                   
            <li>     
                <i class=""></i><a href="{{route('home')}}"><i class="bi bi-house-door"></i>Home</a>            
            </li> 
            <li>
                <i class=""></i><a href ="{{ route('banner') }}"><i class="bi bi-house-door"></i>Banner Management</a>
            </li>        
           
            
            <li>            
                <i class=""></i><a href="{{route('about')}}"><i class="bi bi-buildings-fill"></i>About</a>            
            </li>
            <li>
                <i class=""></i><a href="{{ route('service') }}"><i class=" bi bi-buildings-fill"></i>Services</a>
            </li> 
            <li>
                <i class=""></i><a href="{{ route(name: 'settings') }}"><i class=" bi bi-buildings-fill"></i>Setting</a>
            </li>            
            <li>
                <i class=""></i><a href="{{ route(name: 'master') }}"><i class=" bi bi-buildings-fill"></i>Masters</a>
            </li> 
                  
            
        </ul>
    </div>
</div>