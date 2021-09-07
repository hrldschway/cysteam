<div class="dropdown dropdown-inline mb-2">
    <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Select Font Family</a>
    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 200px">
        <!--begin::Navigation-->
        <ul class="navi navi-hover">
            <li class="navi-header pb-1">
                <span class="text-primary text-uppercase font-weight-bold font-size-sm">Select Font:</span>
            </li>
            <li class="navi-item">
                <button onclick="defaultFont();" class="navi-link d-flex justify-content-start w-100">
                    <span class="navi-icon">
                        <i class="fas fa-pen-alt"></i>
                    </span>
                    <span class="navi-text text-left ml-5">Default Font</span>
                </button>
            </li>
            <li class="navi-item">
                <button onclick="fontSans();" class="navi-link d-flex justify-content-start w-100">
                    <span class="navi-icon">
                        <i class="fas fa-pen-alt"></i>
                    </span>
                    <span class="navi-text text-left ml-5">Sans-serif</span>
                </button>
            </li>
            <li class="navi-item">
                <button onclick="fontCenturyGothic();" class="navi-link d-flex justify-content-start w-100">
                    <span class="navi-icon">
                        <i class="fas fa-pen-alt"></i>
                    </span>
                    <span class="navi-text text-left ml-5">Century Gothic</span>
                </button>
            </li>
            <li class="navi-item">
                <button onclick="fontTimes();" class="navi-link d-flex justify-content-start w-100">
                    <span class="navi-icon">
                        <i class="fas fa-pen-alt"></i>
                    </span>
                    <span class="navi-text text-left ml-5">Time New Roman</span>
                </button>
            </li>
            <li class="navi-item">
                <button onclick="fontCalibri();" class="navi-link d-flex justify-content-start w-100">
                    <span class="navi-icon">
                        <i class="fas fa-pen-alt"></i>
                    </span>
                    <span class="navi-text text-left ml-5">Calibri</span>
                </button>
            </li>
            <li class="navi-item">
                <button onclick="fontCourier();" class="navi-link d-flex justify-content-start w-100">
                    <span class="navi-icon">
                        <i class="fas fa-pen-alt"></i>
                    </span>
                    <span class="navi-text text-left ml-5">Courier</span>
                </button>
            </li>
        </ul>
        <!--end::Navigation-->
    </div>
</div>

@section('script1')
<script>
    function defaultFont() 
    {
        document.getElementById('font').className = "DefaultClass";
    }

    function fontSans() 
    {
        document.getElementById('font').className = "fontSans";
    }

    function fontCenturyGothic() 
    {
        document.getElementById('font').className = "fontCenturyGothic";
    }

    function fontTimes() 
    {
        document.getElementById('font').className = "fontTimes";
    }

    function fontCalibri() 
    {
        document.getElementById('font').className = "fontCalibri";
    }

    function fontCourier() 
    {
        document.getElementById('font').className = "fontCourier";
    }
</script>
@endsection