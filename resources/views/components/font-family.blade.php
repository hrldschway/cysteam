<div class="dropdown dropdown-inline mb-2" onload="checkFontCookie()">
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

            <li class="navi-item">
                <button onclick="checkFontCookie()" class="navi-link d-flex justify-content-start w-100">
                    <span class="navi-icon">
                        <i class="fas fa-pen-alt"></i>
                    </span>
                    <span class="navi-text text-left ml-5">Test</span>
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
        
        setFontCookie("selectedFont", "DefaultClass");
    }

    function fontSans() 
    {
        document.getElementById('font').className = "fontSans";
        
        setFontCookie("selectedFont", "fontSans");
    }

    function fontCenturyGothic() 
    {
        document.getElementById('font').className = "fontCenturyGothic";
        
        setFontCookie("selectedFont", "fontCenturyGothic");
    }

    function fontTimes() 
    {
        document.getElementById('font').className = "fontTimes";
        
        setFontCookie("selectedFont", "fontTimes");
    }

    function fontCalibri() 
    {
        document.getElementById('font').className = "fontCalibri";

        setFontCookie("selectedFont", "fontCalibri");
    }

    function fontCourier() 
    {
        document.getElementById('font').className = "fontCourier";

        setFontCookie("selectedFont", "fontCourier");
    }

    function setFontCookie(name, value)
    {
        let expires = "; expires=Thu, 31 Dec 2099 12:00:00 UTC +8";
        document.cookie = name + "=" + value + expires + "; path=/";
    }

    function getFontCookie(value)
    {
        let name = value + "=";
        let decodedFontCookie = decodeURIComponent(document.cookie);
        let ca = decodedFontCookie.split(';');

        for(let i = 0; i <ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') {
                c = c.substring(1);
            }

            if (c.indexOf(name) == 0) {
                return c.substring(name.length, c.length);
            }
        }
        return "";
    }

    window.onload = function checkFontCookie() {
        let font = getFontCookie("selectedFont");
        if (font != "") {
            document.getElementById('font').className = font;
        }
    }
</script>
@endsection