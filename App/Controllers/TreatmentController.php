<?php

namespace App\Controllers;

use App\Models\Animal;
use App\Models\Treatment;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class TreatmentController
 * Handles CRUD operations for treatments of animals in the shelter.
 *
 * @package App\Controllers
 */
class TreatmentController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * In this implementation, all actions are authorized unconditionally.
     *
     * @param string $action The action name to authorize.
     * @return bool Returns true, allowing all actions.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Displays all treatments together with the treated animals.
     *
     * @return Response The response object containing the rendered list of treatments.
     */
    public function index(Request $request): Response
    {
        return $this->html(['treatments' => Treatment::getAll(orderBy: '`treatmentDate` DESC')]);
    }

    /**
     * Displays the form for adding a new treatment.
     *
     * @return Response The response object containing the rendered form.
     */
    public function add(Request $request): Response
    {
        return $this->html(['treatment' => new Treatment(), 'animals' => Animal::getAll()]);
    }

    /**
     * Displays the form for editing an existing treatment.
     *
     * @return Response The response object containing the rendered form filled with the treatment data.
     * @throws HttpException If the treatment does not exist.
     */
    public function edit(Request $request): Response
    {
        return $this->html(['treatment' => $this->findTreatment($request), 'animals' => Animal::getAll()]);
    }

    /**
     * Saves a new or an edited treatment and redirects to the list of treatments.
     *
     * @return Response The redirect response to the list of treatments.
     * @throws HttpException If the edited treatment or the selected animal does not exist or the request is not POST.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        if (Animal::getOne((int)$request->value('animalId')) === null) {
            throw new HttpException(400, 'Vybrané zviera neexistuje.');
        }
        $treatment = (int)$request->value('id') > 0 ? $this->findTreatment($request) : new Treatment();
        $treatment->setFromRequest($request);
        $treatment->save();

        return $this->redirect($this->url('treatment.index'));
    }

    /**
     * Deletes a treatment and redirects to the list of treatments.
     *
     * @return Response The redirect response to the list of treatments.
     * @throws HttpException If the treatment does not exist or the request is not POST.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $this->findTreatment($request)->delete();

        return $this->redirect($this->url('treatment.index'));
    }

    /**
     * Loads the treatment identified by the `id` request parameter.
     *
     * @throws HttpException If the treatment does not exist.
     */
    private function findTreatment(Request $request): Treatment
    {
        $treatment = Treatment::getOne((int)$request->value('id'));
        if ($treatment === null) {
            throw new HttpException(404, 'Ošetrenie neexistuje.');
        }
        return $treatment;
    }
}
