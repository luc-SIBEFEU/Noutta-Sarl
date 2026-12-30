<h1>Nouveau message depuis le site NOUTTA Sarl</h1>
<p><strong>Nom :</strong> {{ $contactData['name'] }}</p>
<p><strong>E-mail :</strong> {{ $contactData['email'] }}</p>
@if (!empty($contactData['phone']))
    <p><strong>Téléphone :</strong> {{ $contactData['phone'] }}</p>
@endif
<p><strong>Objet :</strong> {{ $contactData['subject'] }}</p>
<p><strong>Message :</strong></p>
<p>{{ $contactData['message'] }}</p>
