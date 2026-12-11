---
title: Returning form errors
description: Send the errors of a submitted form back to postForm() of @silarhi/app-js, keyed by the paths formView() reads.
sidebar:
    order: 6
---

A form submitted through `postForm()` of `@silarhi/app-js/http` gets its errors back by the paths `formView()` reads:

```php
// src/Controller/PartyController.php
namespace App\Controller;

use App\Entity\Party;
use App\Form\PartyType;
use Silarhi\AppJsBundle\Http\FormViolationsResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PartyController extends AbstractController
{
    #[Route('/parties/{id}/edit', name: 'party_edit')]
    public function edit(Request $request, Party $party): Response
    {
        $form = $this->createForm(PartyType::class, $party);
        $form->handleRequest($request);

        if ($form->isSubmitted() && !$form->isValid()) {
            return new FormViolationsResponse($form); // a 422
        }

        // ...
    }
}
```

```json
{
    "violations": [
        { "path": "", "message": "…" },
        { "path": "phones.0.number", "message": "This value is not valid." }
    ]
}
```

```ts
// assets/js/pages/party.ts
import { formView, showViolations } from '@silarhi/app-js/form'
import { postForm, violationsOf } from '@silarhi/app-js/http'

// ...
try {
    await postForm(element.action, element)
} catch (error) {
    // is-invalid and invalid-feedback on each field, the errors of the form itself first in it
    clear = showViolations(formView(element), violationsOf(error))
}
```

The path of an error is the one of the form it is attached to, the root form's name left out; `''` holds the errors of
the form itself. The errors come in the order the fields are rendered.

`FormViolationsResponse` is a `JsonResponse`: its second and third arguments set another status and headers.
`FormViolations::collect($form)` gives the same list, for a response of your own:

```php
use Silarhi\AppJsBundle\Form\FormViolations;

$violations = FormViolations::collect($form); // [['path' => 'phones.0.number', 'message' => '…'], …]
```
