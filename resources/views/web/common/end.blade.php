</body>
@php 
        $write_footer_script = write_footer_script();
        @endphp
         @if(isset($write_footer_script) && !empty($write_footer_script))
        @foreach($write_footer_script as $f_val)
            <?= $f_val['content']?>
        @endforeach  
        @endif  
</html>