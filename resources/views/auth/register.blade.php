<form>
  <div class="bs-stack-5">
    <div class="border-bottom border-secondary-subtle pb-3">
      <h2 class="text-base/7 fw-semibold text-body">Profile</h2>
      <p class="mt-1 text-sm/6 text-body-secondary">This information will be displayed publicly so be careful what you share.</p>

      <div class="mt-3 d-grid bs-cols-1 gap-x-6 gap-y-8 bs-sm-cols-6">
        <div class="bs-sm-col-span-4">
          <label for="username" class="d-block text-sm/6 fw-medium text-body">Username</label>
          <div class="mt-2">
            <div class="d-flex align-items-center rounded-2 bg-body ps-3 -outline-offset-1">
              <div class="flex-shrink-0 fs-6 text-body-secondary user-select-none text-sm/6">workcation.com/</div>
              <input id="username" type="text" name="username" placeholder="janesmith" class="d-block min-w-0 flex-grow-1 bg-body py-2 pe-3 ps-1 fs-6 text-body text-sm/6" />
            </div>
          </div>
        </div>

        <div class="bs-col-span-full">
          <label for="about" class="d-block text-sm/6 fw-medium text-body">About</label>
          <div class="mt-2">
            <textarea id="about" name="about" rows="3" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6"></textarea>
          </div>
          <p class="mt-3 text-sm/6 text-body-secondary">Write a few sentences about yourself.</p>
        </div>

        <div class="bs-col-span-full">
          <label for="photo" class="d-block text-sm/6 fw-medium text-body">Photo</label>
          <div class="mt-2 d-flex align-items-center gap-x-3">
            <svg viewBox="0 0 24 24" fill="currentColor" data-slot="icon" aria-hidden="true" class="size-12 text-light">
              <path d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd" fill-rule="evenodd" />
            </svg>
            <button type="button" class="rounded-2 bg-body px-3 py-2 fs-sm fw-semibold text-body shadow-sm inset-ring inset-ring-gray-300">Change</button>
          </div>
        </div>

        <div class="bs-col-span-full">
          <label for="cover-photo" class="d-block text-sm/6 fw-medium text-body">Cover photo</label>
          <div class="mt-2 d-flex justify-content-center rounded-3 border border-dashed border-secondary-subtle px-3 py-3">
            <div class="text-center">
              <svg viewBox="0 0 24 24" fill="currentColor" data-slot="icon" aria-hidden="true" class="mx-auto size-12 text-light">
                <path d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z" clip-rule="evenodd" fill-rule="evenodd" />
              </svg>
              <div class="mt-3 d-flex text-sm/6 text-body-secondary">
                <label for="file-upload" class="position-relative cursor-pointer rounded-2 bg-transparent fw-semibold text-indigo">
                  <span>Upload a file</span>
                  <input id="file-upload" type="file" name="file-upload" class="visually-hidden" />
                </label>
                <p class="ps-1">or drag and drop</p>
              </div>
              <p class="text-xs/5 text-body-secondary">PNG, JPG, GIF up to 10MB</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="border-bottom border-secondary-subtle pb-3">
      <h2 class="text-base/7 fw-semibold text-body">Personal Information</h2>
      <p class="mt-1 text-sm/6 text-body-secondary">Use a permanent address where you can receive mail.</p>

      <div class="mt-3 d-grid bs-cols-1 gap-x-6 gap-y-8 bs-sm-cols-6">
        <div class="bs-sm-col-span-3">
          <label for="first-name" class="d-block text-sm/6 fw-medium text-body">First name</label>
          <div class="mt-2">
            <input id="first-name" type="text" name="first-name" autocomplete="given-name" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6" />
          </div>
        </div>

        <div class="bs-sm-col-span-3">
          <label for="last-name" class="d-block text-sm/6 fw-medium text-body">Last name</label>
          <div class="mt-2">
            <input id="last-name" type="text" name="last-name" autocomplete="family-name" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6" />
          </div>
        </div>

        <div class="bs-sm-col-span-4">
          <label for="email" class="d-block text-sm/6 fw-medium text-body">Email address</label>
          <div class="mt-2">
            <input id="email" type="email" name="email" autocomplete="email" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6" />
          </div>
        </div>

        <div class="bs-sm-col-span-3">
          <label for="country" class="d-block text-sm/6 fw-medium text-body">Country</label>
          <div class="mt-2 d-grid bs-cols-1">
            <select id="country" name="country" autocomplete="country-name" class="col-start-1 row-start-1 w-100 appearance-none rounded-2 bg-body py-2 pe-3 ps-3 fs-6 text-body -outline-offset-1 text-sm/6">
              <option>United States</option>
              <option>Canada</option>
              <option>Mexico</option>
            </select>
            <svg viewBox="0 0 16 16" fill="currentColor" data-slot="icon" aria-hidden="true" class="pe-none col-start-1 row-start-1 me-2 size-5 align-self-center justify-self-end text-body-secondary size-4">
              <path d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
            </svg>
          </div>
        </div>

        <div class="bs-col-span-full">
          <label for="street-address" class="d-block text-sm/6 fw-medium text-body">Street address</label>
          <div class="mt-2">
            <input id="street-address" type="text" name="street-address" autocomplete="street-address" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6" />
          </div>
        </div>

        <div class="bs-sm-col-span-2 col-start-1">
          <label for="city" class="d-block text-sm/6 fw-medium text-body">City</label>
          <div class="mt-2">
            <input id="city" type="text" name="city" autocomplete="address-level2" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6" />
          </div>
        </div>

        <div class="bs-sm-col-span-2">
          <label for="region" class="d-block text-sm/6 fw-medium text-body">State / Province</label>
          <div class="mt-2">
            <input id="region" type="text" name="region" autocomplete="address-level1" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6" />
          </div>
        </div>

        <div class="bs-sm-col-span-2">
          <label for="postal-code" class="d-block text-sm/6 fw-medium text-body">ZIP / Postal code</label>
          <div class="mt-2">
            <input id="postal-code" type="text" name="postal-code" autocomplete="postal-code" class="d-block w-100 rounded-2 bg-body px-3 py-2 fs-6 text-body -outline-offset-1 text-sm/6" />
          </div>
        </div>
      </div>
    </div>

    <div class="border-bottom border-secondary-subtle pb-3">
      <h2 class="text-base/7 fw-semibold text-body">Notifications</h2>
      <p class="mt-1 text-sm/6 text-body-secondary">We'll always let you know about important changes, but you pick what else you want to hear about.</p>

      <div class="mt-3 bs-stack-5">
        <fieldset>
          <legend class="text-sm/6 fw-semibold text-body">By email</legend>
          <div class="mt-3 bs-stack-4">
            <div class="d-flex gap-3">
              <div class="d-flex h-6 flex-shrink-0 align-items-center">
                <div class="group d-grid size-4 bs-cols-1">
                  <input id="comments" type="checkbox" name="comments" checked aria-describedby="comments-description" class="col-start-1 row-start-1 appearance-none rounded-1 border border-secondary-subtle bg-body checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 forced-colors:appearance-auto" />
                  <svg viewBox="0 0 14 14" fill="none" class="pe-none col-start-1 row-start-1 size-3.5 align-self-center justify-self-center stroke-white group-has-disabled:stroke-gray-950/25">
                    <path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-checked:opacity-100" />
                    <path d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-indeterminate:opacity-100" />
                  </svg>
                </div>
              </div>
              <div class="text-sm/6">
                <label for="comments" class="fw-medium text-body">Comments</label>
                <p id="comments-description" class="text-body-secondary">Get notified when someones posts a comment on a posting.</p>
              </div>
            </div>
            <div class="d-flex gap-3">
              <div class="d-flex h-6 flex-shrink-0 align-items-center">
                <div class="group d-grid size-4 bs-cols-1">
                  <input id="candidates" type="checkbox" name="candidates" aria-describedby="candidates-description" class="col-start-1 row-start-1 appearance-none rounded-1 border border-secondary-subtle bg-body checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 forced-colors:appearance-auto" />
                  <svg viewBox="0 0 14 14" fill="none" class="pe-none col-start-1 row-start-1 size-3.5 align-self-center justify-self-center stroke-white group-has-disabled:stroke-gray-950/25">
                    <path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-checked:opacity-100" />
                    <path d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-indeterminate:opacity-100" />
                  </svg>
                </div>
              </div>
              <div class="text-sm/6">
                <label for="candidates" class="fw-medium text-body">Candidates</label>
                <p id="candidates-description" class="text-body-secondary">Get notified when a candidate applies for a job.</p>
              </div>
            </div>
            <div class="d-flex gap-3">
              <div class="d-flex h-6 flex-shrink-0 align-items-center">
                <div class="group d-grid size-4 bs-cols-1">
                  <input id="offers" type="checkbox" name="offers" aria-describedby="offers-description" class="col-start-1 row-start-1 appearance-none rounded-1 border border-secondary-subtle bg-body checked:border-indigo-600 checked:bg-indigo-600 indeterminate:border-indigo-600 indeterminate:bg-indigo-600 forced-colors:appearance-auto" />
                  <svg viewBox="0 0 14 14" fill="none" class="pe-none col-start-1 row-start-1 size-3.5 align-self-center justify-self-center stroke-white group-has-disabled:stroke-gray-950/25">
                    <path d="M3 8L6 11L11 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-checked:opacity-100" />
                    <path d="M3 7H11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="opacity-0 group-has-indeterminate:opacity-100" />
                  </svg>
                </div>
              </div>
              <div class="text-sm/6">
                <label for="offers" class="fw-medium text-body">Offers</label>
                <p id="offers-description" class="text-body-secondary">Get notified when a candidate accepts or rejects an offer.</p>
              </div>
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend class="text-sm/6 fw-semibold text-body">Push notifications</legend>
          <p class="mt-1 text-sm/6 text-body-secondary">These are delivered via SMS to your mobile phone.</p>
          <div class="mt-3 bs-stack-4">
            <div class="d-flex align-items-center gap-x-3">
              <input id="push-everything" type="radio" name="push-notifications" checked class="position-relative size-4 appearance-none rounded-pill border border-secondary-subtle bg-body not-checked:before:hidden checked:border-indigo-600 checked:bg-indigo-600 forced-colors:appearance-auto forced-colors:before:hidden" />
              <label for="push-everything" class="d-block text-sm/6 fw-medium text-body">Everything</label>
            </div>
            <div class="d-flex align-items-center gap-x-3">
              <input id="push-email" type="radio" name="push-notifications" class="position-relative size-4 appearance-none rounded-pill border border-secondary-subtle bg-body not-checked:before:hidden checked:border-indigo-600 checked:bg-indigo-600 forced-colors:appearance-auto forced-colors:before:hidden" />
              <label for="push-email" class="d-block text-sm/6 fw-medium text-body">Same as email</label>
            </div>
            <div class="d-flex align-items-center gap-x-3">
              <input id="push-nothing" type="radio" name="push-notifications" class="position-relative size-4 appearance-none rounded-pill border border-secondary-subtle bg-body not-checked:before:hidden checked:border-indigo-600 checked:bg-indigo-600 forced-colors:appearance-auto forced-colors:before:hidden" />
              <label for="push-nothing" class="d-block text-sm/6 fw-medium text-body">No push notifications</label>
            </div>
          </div>
        </fieldset>
      </div>
    </div>
  </div>

  <div class="mt-3 d-flex align-items-center justify-content-end gap-x-6">
    <button type="button" class="text-sm/6 fw-semibold text-body">Cancel</button>
    <button type="submit" class="rounded-2 btn-indigo px-3 py-2 fs-sm fw-semibold text-white shadow-sm">Save</button>
  </div>
</form>