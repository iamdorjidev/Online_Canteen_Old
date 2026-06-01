Click Here to reset:<br>
<a href="{{$link = url('forgot_password_reset',$token).'?email='.urlencode($user->getEmailForPasswordReset())}}">{{$link}}</a>