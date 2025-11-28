@if(Session::has('warning1'))
<script  type="text/javascript">
   swal({
       title:'الإضافة 😊',
       text:"{{Session::get('warning1')}}",
       type:'error',
       timer:5000
   }).then((value) => {
     //location.reload();
   }).catch(swal.noop);
</script>
@endif